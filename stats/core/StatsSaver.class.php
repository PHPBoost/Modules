<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Regis VIARRE <crowkait@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 15
 * @since       PHPBoost 2.0 - 2008 08 23
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      mipel <mipel@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class StatsSaver
{
    /**
     * Compute Stats of Site Referers
     */
    public static function compute_referer(): void
    {
        $referer = parse_url(AppContext::get_request()->get_url_referrer());
        if (!empty($referer))
        {
            // Keywords detection
            $is_search_engine = false;
            $search_engine = $query_param = '';
            if (!empty($referer['host']))
            {
                $engines = [
                    'dmoz'		=> 'q',
                    'aol'		=> 'q',
                    'ask'		=> 'q',
                    'google'	=> 'q',
                    'bing'		=> 'q',
                    'hotbot'	=> 'q',
                    'teoma'		=> 'q',
                    'exalead'	=> 'q',
                    'yahoo'		=> 'p',
                    'lycos'		=> 'query',
                    'kanoodle'	=> 'query',
                    'voila'		=> 'kw',
                    'baidu'		=> 'wd',
                    'yandex'	=> 'text'
                ];

                foreach ($engines as $engine => $param)
                {
                    if (TextHelper::strpos($referer['host'], $engine) !== false)
                    {
                        $is_search_engine = true;
                        $search_engine = $engine;
                        $query_param = $param;
                        break;
                    }
                }
            }

            if ($is_search_engine)
            {
                $query = !empty($referer['query']) ? $referer['query'] . '&' : '';

                if (TextHelper::strpos($query, $query_param . '=') !==  false)
                {
                    $pattern = '/' . $query_param . '=(.*?)&/si';
                    preg_match($pattern, $query, $matches);
                    $keyword = TextHelper::strprotect(mb_convert_encoding(urldecode(TextHelper::strtolower($matches[1])), 'ISO-8859-1', 'UTF-8'));

                    $check_search_engine = PersistenceContext::get_querier()->count(StatsSetup::$stats_referer_table, 'WHERE url = :url AND relative_url = :keyword', ['url' => $search_engine, 'keyword' => $keyword]);
                    if (!empty($keyword))
                    {
                        if (!empty($check_search_engine))
                        {
                            PersistenceContext::get_querier()->inject("UPDATE " . StatsSetup::$stats_referer_table . " SET total_visit = total_visit + 1, today_visit = today_visit + 1, last_update = '" . time() . "' WHERE url = '" . $search_engine . "' AND relative_url = '" . $keyword . "'");
                        }
                        else
                        {
                            PersistenceContext::get_querier()->insert(StatsSetup::$stats_referer_table, ['url' => $search_engine, 'relative_url' => $keyword, 'total_visit' => 1, 'today_visit' => 1, 'yesterday_visit' => 0, 'nbr_day' => 1, 'last_update' => time(), 'type' => 1]);
                        }
                    }
                }
            }
            elseif (!empty($referer['host']))
            {
                $referer['scheme'] = !empty($referer['scheme']) ? $referer['scheme'] : 'http';
                // Referer detection
                $url = addslashes($referer['scheme'] . '://' . $referer['host']);
                if (TextHelper::strpos($url, HOST) === false)
                {
                    $referer['path'] = !empty($referer['path']) ? $referer['path'] : '';
                    $relative_url = addslashes(((TextHelper::substr($referer['path'], 0, 1) == '/') ? $referer['path'] : ('/' . $referer['path'])) . (!empty($referer['query']) ? '?' . $referer['query'] : '') . (!empty($referer['fragment']) ? '#' . $referer['fragment'] : ''));

                    $check_url = PersistenceContext::get_querier()->count(StatsSetup::$stats_referer_table, 'WHERE url = :url AND relative_url = :relative_url', ['url' => $url, 'relative_url' => $relative_url]);
                    if (!empty($check_url))
                    {
                        PersistenceContext::get_querier()->inject("UPDATE " . StatsSetup::$stats_referer_table . " SET total_visit = total_visit + 1, today_visit = today_visit + 1, last_update = '" . time() . "' WHERE url = '" . $url . "' AND relative_url = '" . $relative_url . "'");
                    }
                    else
                    {
                        PersistenceContext::get_querier()->insert(StatsSetup::$stats_referer_table, ['url' => $url, 'relative_url' => $relative_url, 'total_visit' => 1, 'today_visit' => 1, 'yesterday_visit' => 0, 'nbr_day' => 1, 'last_update' => time(), 'type' => 0]);
                    }
                }
            }
        }
    }

    /**
     * Compute Stats of Site Users
     */
    public static function compute_users(): void
    {
        // Include once per day and per visitor
        $_SERVER['HTTP_USER_AGENT'] = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';

        if (TextHelper::strpos($_SERVER['HTTP_USER_AGENT'], 'libwww') !== false)
        { //Evite les bots.
            return;
        }

        // Delete images from cache
        $array_stats_img = ['browsers.png', 'os.png', 'lang.png'];
        foreach ($array_stats_img as $key => $value)
        {
            if (file_exists(PATH_TO_ROOT . '/cache/' . $value))
            {
                unlink(PATH_TO_ROOT . '/cache/' . $value);
            }
        }

        // Browser detection
        $array_browser = [
            'opera'                  => 'opera',
            'firefox'                => 'firefox',
            'msie|internet explorer' => 'internetexplorer',
            'edge'                   => 'edge',
            'chrome'                 => 'chrome',
            'safari'                 => 'safari',
            'konqueror'              => 'konqueror',
            'netscape'               => 'netscape',
            'seamonkey'              => 'seamonkey',
            'mozilla'                => 'mozilla',
            'aol'                    => 'aol',
            'lynx'                   => 'lynx',
            'camino'                 => 'camino',
            'links'                  => 'links',
            'galeon'                 => 'galeaon',
            'phoenix'                => 'phoenix',
            'chimera'                => 'chimera',
            'k-meleon'               => 'k-meleon',
            'icab'                   => 'icab',
            'ncsa mosaic'            => 'ncsa mosaic',
            'amaya'                  => 'amaya',
            'omniweb'                => 'omniweb',
            'hotjava'                => 'hotjava',
            'browsex'                => 'browsex',
            'amigavoyager'           => 'amigavoyager',
            'amiga-aweb'             => 'amiga-aweb',
            'ibrowse'                => 'ibrowse',
            'samsung|sony|nokia|blackberry|android|ipod|iphone|opera mini|palm|iemobile|smartphone|symbian' => 'phone'
        ];
        if (!empty($_SERVER['HTTP_USER_AGENT']) ) // Ignore if user agent is empty.
        {
            $browser = 'other';
            foreach ($array_browser as $regex => $name)
            {
                if (preg_match('`' . $regex . '`iu', $_SERVER['HTTP_USER_AGENT']))
                {
                    $browser = $name;
                    break;
                }
            }
            self::write_stats('browsers', $browser);
        }

        // O.S. detection
        $array_os = [
            'android'                   => 'android',
            'iphone|ipad'               => 'ios',
            'windows nt 10.0'           => 'windows11',
            'windows nt 6.3'            => 'windows8.1',
            'windows nt 6.2'            => 'windows8',
            'windows nt 6.1|seven'      => 'windowsseven',
            'linux|x11'                 => 'linux',
            'macintosh|mac|ppc|powerpc' => 'macintosh',
            'samsung|sony|nokia|blackberry|ipod|opera mini|palm|phone|iemobile|smartphone|symbian' => 'phone'
        ];
        if (!empty($_SERVER['HTTP_USER_AGENT']) ) // Ignore if user agent is empty.
        {
            $os = 'other';
            foreach ($array_os as $regex => $name)
            {
                if (preg_match('`' . $regex . '`iu', $_SERVER['HTTP_USER_AGENT']))
                {
                    $os = $name;
                    break;
                }
            }
            self::write_stats('os', $os);
        }

        // User lang detection
        if (!empty($_SERVER['HTTP_ACCEPT_LANGUAGE']))
        {
            $user_lang = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);
            $favorite_lang = !empty($user_lang[0]) ? TextHelper::strtolower($user_lang[0]) : '';
            if (TextHelper::strpos($favorite_lang, '-') !== false)
            {
                $favorite_lang = preg_replace('`[a-z]{2}\-([a-z]{2})`iu', '$1', $favorite_lang);
            }
            $lang = str_replace(['en', 'cs', 'sv', 'fa', 'ja', 'ko', 'he', 'da', 'gb'], ['uk', 'cz', 'se', 'ir', 'jp', 'kr', 'il', 'dk', 'uk'], $favorite_lang);
            $lang = TextHelper::substr($lang, 0, 2);

            if (!empty($lang)) //On ignore ceux qui n'ont pas renseigné le champs.
            {
                $wlang = 'other';
                if (Countries::is_available($lang))
                {
                    $wlang = $lang;
                }
                self::write_stats('lang', $wlang);
            }
        }
    }

    public static function register_bot(): void
    {
        $current_robot = Robots::get_current_robot_name();
        if ($current_robot !== null)
        {
            self::write_robots_stats($current_robot);
        }
    }

    /**
     * This function is called by the kernel on each displayed page to count the number of pages seen at each hour.
     */
    public static function update_pages_displayed(): void
    {
        self::write_stats('pages', Date::to_format(Date::DATE_NOW, 'G'));
    }

    /**
     * Retrieve stats from file
     * @param string $stat_name The name of the stats file.
     */
    public static function retrieve_stats(string $stat_name): array
    {
        $stats_array = [];

        $file = new File(ModulesManager::get_module_path('stats') . '/cache/' . $stat_name . '.txt');
        if ($file->exists())
        {
            $file_content = $file->read();
            if ($file_content)
            {
                $decoded_stats = TextHelper::deserialize($file_content);
                $stats_array = is_array($decoded_stats) ? $decoded_stats : [];
            }
        }
        return $stats_array;
    }

    /**
     * Save stats to file
     */
    private static function write_stats(string $stat_name, string $stats_item): void
    {
        $file = new File(ModulesManager::get_module_path('stats') . '/cache/' . $stat_name . '.txt');
        if (!$file->exists() || $file->is_writable())
        {
            $handle = @fopen($file->get_path(), 'c+b');
            if ($handle === false)
            {
                throw new IOException('Can\'t open the stats file for writing : ' . $file->get_path());
            }
            flock($handle, LOCK_EX);
            $content = stream_get_contents($handle);
            $decoded = $content ? TextHelper::deserialize($content) : null;
            $stats_array = is_array($decoded) ? $decoded : [];

            if (isset($stats_array[TextHelper::strtolower($stats_item)]))
            {
                $stats_array[TextHelper::strtolower($stats_item)]++;
            }
            else
            {
                $stats_array[TextHelper::strtolower($stats_item)] = 1;
            }

            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, TextHelper::serialize($stats_array));
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /**
     * Save robots stats to file
     */
    private static function write_robots_stats(string $current_robot): void
    {
        $file = new File(ModulesManager::get_module_path('stats') . '/cache/robots.txt');
        if (!$file->exists() || $file->is_writable())
        {
            $handle = @fopen($file->get_path(), 'c+b');
            if ($handle === false)
            {
                throw new IOException('Can\'t open the stats file for writing : ' . $file->get_path());
            }
            flock($handle, LOCK_EX);
            $content = stream_get_contents($handle);
            $decoded = $content ? TextHelper::deserialize($content) : null;
            $stats_array = is_array($decoded) ? $decoded : [];

            // Build possible names for the same robot
            $list = [
                TextHelper::strtolower($current_robot),
                TextHelper::ucfirst(TextHelper::strtolower($current_robot))
            ];

            if (preg_match('`bot`iu', $current_robot) && !preg_match('`robot`iu', $current_robot))
            {
                $bot_name = preg_replace('`bot$`iu', '', $current_robot);
                $list[] = TextHelper::strtolower($bot_name);
                $list[] = TextHelper::ucfirst(TextHelper::strtolower($bot_name));
            }

            if (preg_match('`spider`iu', $current_robot))
            {
                $bot_name = preg_replace('`spider$`iu', '', $current_robot);
                $list[] = TextHelper::strtolower($bot_name);
                $list[] = TextHelper::ucfirst(TextHelper::strtolower($bot_name));
            }

            // Merge old keys into $current_robot
            foreach ($list as $name)
            {
                if (!isset($stats_array[$name]))
                {
                    continue;
                }

                // Normalize source value (may be scalar or array)
                if (is_array($stats_array[$name]))
                {
                    $source_visits = isset($stats_array[$name]['visits_number'])
                        ? (int)$stats_array[$name]['visits_number']
                        : 0;
                }
                else
                {
                    $source_visits = (int)$stats_array[$name];
                }

                // Normalize target
                if (!isset($stats_array[$current_robot]))
                    {
                    $stats_array[$current_robot] = $source_visits;
                }
                else
                {
                    if (is_array($stats_array[$current_robot]))
                    {
                        if (!isset($stats_array[$current_robot]['visits_number']))
                        {
                            $stats_array[$current_robot]['visits_number'] = 0;
                        }
                        $stats_array[$current_robot]['visits_number'] += $source_visits;
                    }
                    else
                    {
                        $stats_array[$current_robot] += $source_visits;
                    }
                }

                unset($stats_array[$name]);
            }

            // Normalize current robot entry to array form and increment
            if (isset($stats_array[$current_robot]))
            {
                if (is_array($stats_array[$current_robot]))
                {
                    if (!isset($stats_array[$current_robot]['visits_number']))
                    {
                        $stats_array[$current_robot]['visits_number'] = 0;
                    }
                    $stats_array[$current_robot]['visits_number']++;
                    $stats_array[$current_robot]['last_seen'] = time();
                }
                else
                {
                    // Was a scalar counter; convert to array
                    $visits_number = (int)$stats_array[$current_robot] + 1;
                    $stats_array[$current_robot] = [
                        'visits_number' => $visits_number,
                        'last_seen'     => time()
                    ];
                }
            }
            else
            {
                // First time we see this robot
                $stats_array[$current_robot] = [
                    'visits_number' => 1,
                    'last_seen'     => time()
                ];
            }

            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, TextHelper::serialize($stats_array));
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}
?>
