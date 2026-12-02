<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Regis VIARRE <crowkait@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 1.2 - 2005 10 27
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

/** @var array $lang */
define('PATH_TO_ROOT', is_dir(__DIR__ . '/../../modules') ? '../..' : '..');

require_once(PATH_TO_ROOT . '/kernel/begin.php');
require_once(ModulesManager::get_module_path('forum') . '/forum_begin.php');
require_once(ModulesManager::get_module_path('forum') . '/forum_tools.php');

$topic = $vars_tpl = [];

$request = AppContext::get_request();

$id_get = $request->get_getint('id', 0);

$is_modo = ForumAuthorizationsService::check_authorizations($id_get)->moderation();

// Check whether the category exists.
if ($id_get != Category::ROOT_CATEGORY && !CategoriesService::get_categories_manager('forum')->get_categories_cache()->category_exists($id_get))
{
    $controller = PHPBoostErrors::unexisting_page();
    DispatchManager::redirect($controller);
}

if (AppContext::get_current_user()->get_delay_readonly() > time()) // Read-only.
{
    $controller = PHPBoostErrors::user_in_read_only();
    DispatchManager::redirect($controller);
}

try
{
    $category = CategoriesService::get_categories_manager('forum')->get_categories_cache()->get_category($id_get);
}
catch (CategoryNotFoundException $e)
{
    $error_controller = PHPBoostErrors::unexisting_page();
    DispatchManager::redirect($error_controller);
}

$locked_cat = ($category->get_status() == ForumCategory::STATUS_LOCKED && !AppContext::get_current_user()->is_admin());

// Get the breadcrumb trail.

/** @var ForumConfig $config */
$Bread_crumb->add($config->get_forum_name(), 'index.php');
$categories = array_reverse(CategoriesService::get_categories_manager('forum')->get_parents($id_get, true));

foreach ($categories as $id => $cat)
{
    if ($cat->get_id() != Category::ROOT_CATEGORY)
    {
        $Bread_crumb->add($cat->get_name(), 'forum' . url('.php?id=' . $cat->get_id(), '-' . $cat->get_id() . '-' . $cat->get_rewrited_name() . '.php'));
    }
}

define('TITLE', LangLoader::get_message('contribution.contribution', 'contribution-lang'));

require_once(PATH_TO_ROOT . '/kernel/header.php');

$new_get    = $request->get_getvalue('new', '');
$idt_get    = $request->get_getvalue('idt', '');
$error_get  = $request->get_getvalue('error', '');
$post_topic = $request->get_postbool('post_topic', false);

$editor = AppContext::get_content_formatting_service()->get_default_editor();
$editor->set_identifier('content');

// Category permission level.
if (ForumAuthorizationsService::check_authorizations($id_get)->read())
{
    $Forumfct = new Forum();

    //Mod anti-flood
    $check_time = false;

    if (ContentManagementConfig::load()->is_anti_flood_enabled() && AppContext::get_current_user()->get_id() != -1)
    {
        try
        {
            $check_time = PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_msg", 'MAX(timestamp) as timestamp', 'WHERE user_id = :user_id', ['user_id' => AppContext::get_current_user()->get_id()]);
        }
        catch (RowNotFoundException $e) {}
    }

    // Display the category breadcrumb trail.
    $i = 0;
    $forum_cats = '';
    // $Bread_crumb->remove_last();
    foreach ($Bread_crumb->get_links() as $key => $array)
    {
        if ($i == 2)
        {
            $forum_cats .= '<a href="' . $array[1] . '" class="offload">' . $array[0] . '</a>';
        }
        elseif ($i > 2)
        {
            $forum_cats .= ' <i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="' . $array[1] . '" class="offload">' . $array[0] . '</a>';
        }
        $i++;
    }

    if ($new_get === 'topic' && empty($error_get)) // New topic.
    {
        $Bread_crumb->add($lang['forum.new.topic'], '');
        if ($post_topic && !empty($id_get))
        {
            if (!ForumAuthorizationsService::check_authorizations($id_get)->write() || $locked_cat)
            {
                AppContext::get_response()->redirect(url(HOST . SCRIPT . '?error=c_write&id=' . $id_get, '', '&') . '#message_helper');
            }

            if ($is_modo)
            {
                $type = $request->get_postint('type', 0);
            }
            else
            {
                $type = 0;
            }

            // Is it locked?
            $check_status = $category->get_status();
            // Always unlocked for admins and moderators.
            if ($is_modo)
            {
                $check_status = ForumCategory::STATUS_UNLOCKED;
            }

            $content  = $request->get_postvalue('content', '');
            $title    = $request->get_postvalue('title', '');
            $subtitle = $request->get_postvalue('desc', '');

            //Mod anti Flood
            if ($check_time !== false && $check_status == ForumCategory::STATUS_UNLOCKED)
            {
                $delay_flood = ContentManagementConfig::load()->get_anti_flood_duration(); // Get the flood delay.
                $delay_expire = time() - $delay_flood; // Calculate when the delay ends.

                //Droit de flooder?.
                if ($check_time >= $delay_expire && !ForumAuthorizationsService::check_authorizations()->flood()) //Flood
                {
                    AppContext::get_response()->redirect(url(HOST . SCRIPT . '?error=flood_t&id=' . $id_get, '', '&') . '#message_helper');
                }
            }

            if ($check_status == ForumCategory::STATUS_UNLOCKED)
            {
                if (!empty($content) && !empty($title)) // Insert a new topic.
                {
                    list($last_topic_id, $last_msg_id) = $Forumfct->Add_topic($id_get, $title, $subtitle, $content, $type); // Insert a new topic.

                    // Add a poll to the topic.
                    $question = $request->get_postvalue('question', '');
                    if (!empty($question))
                    {
                        $poll_type = $request->get_postint('poll_type', 0);
                        $poll_type = ($poll_type == 0 || $poll_type == 1) ? $poll_type : 0;

                        $answers = [];
                        $nbr_votes = 0;
                        for ($i = 0; $i < 20; $i++)
                        {
                            $answer = str_replace('|', '', $request->get_postvalue('a'.$i, ''));
                            if (!empty($answer))
                            {
                                $answers[$i] = $answer;
                                $nbr_votes++;
                            }
                        }
                        $Forumfct->Add_poll($last_topic_id, $question, $answers, $nbr_votes, $poll_type); // Add the poll.
                    }

                    AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $last_topic_id, '-' . $last_topic_id . '.php', '&') . '#m' . $last_msg_id);
                }
                else
                {
                    AppContext::get_response()->redirect(url(HOST . SCRIPT . '?error=incomplete_t&id=' . $id_get, '', '&') . '#message_helper');
                }
            }
            else // Locked.
            {
                AppContext::get_response()->redirect(url(HOST . SCRIPT . '?error=c_locked&id=' . $id_get, '', '&') . '#message_helper');
            }
        }
        else
        {
            if (!ForumAuthorizationsService::check_authorizations($id_get)->write() || $locked_cat)
            {
                $controller = new UserErrorController($lang['warning.error'], $locked_cat ? $lang['forum.error.locked.category'] : $lang['forum.error.category.right']);
                DispatchManager::redirect($controller);
            }

            $view = new FileTemplate('forum/forum_post.tpl');
            $view->add_lang($lang);

            if (ForumAuthorizationsService::check_authorizations($id_get)->moderation())
            {
                $view->put_all([
                    'C_FORUM_POST_TYPE'      => true,
                    'C_NORMAL_TYPE_SELECTED' => true
                ]);
            }

            // List poll choices (maximum 20).
            $nbr_poll_field = 0;
            for ($i = 0; $i < 5; $i++)
            {
                $view->assign_block_vars('answers_poll', [
                    'ID'     => $i,
                    'ANSWER' => ''
                ]);
                $nbr_poll_field++;
            }

            $vars_tpl = [
                'C_ADD_POLL_FIELD'       => true,
                'C_SIMPLE_POLL_SELECTED' => true,
                'C_DISPLAY_POLL'         => false,

                'FORUM_NAME'             => $config->get_forum_name(),
                'CATEGORY_NAME'          => $category->get_name(),
                'TITLE'                  => '',
                'DESCRIPTION'            => '',
                'IDTOPIC'                => 0,
                'KERNEL_EDITOR'          => $editor->display(),
                'NBR_POLL_FIELD'         => $nbr_poll_field,

                'U_ACTION'               => 'post.php' . url('?new=topic&amp;id=' . $id_get . '&amp;token=' . AppContext::get_session()->get_token()),
                'U_CATEGORY'             => 'forum' . url('.php?id=' . $id_get, '-' . $id_get . '.php'),
                'U_TITLE_T'              => 'post' . url('.php?new=topic&amp;id=' . $id_get),

                'L_ACTION'               => $lang['forum.new.topic'],
            ];

            $view->put_all($vars_tpl);

            $view->put('FORUM_TOP', $top_view);
            $view->put('FORUM_BOTTOM', $bottom_view);
            $view->display();
        }
    }
    elseif ($new_get === 'n_msg' && empty($error_get)) // New message.
    {
        if (!ForumAuthorizationsService::check_authorizations($id_get)->write())
        {
            AppContext::get_response()->redirect(url(HOST . SCRIPT . '?error=c_write&id=' . $id_get, '', '&') . '#message_helper');
        }

        try
        {
            $topic = PersistenceContext::get_querier()->select_single_row_query('
                SELECT user_id, id_category, title, nbr_msg, last_user_id, last_msg_id, status
                FROM ' . PREFIX . 'forum_topics
                WHERE id=:id
                ', [
                    'id' => $idt_get
                ]
            );
        }
        catch (RowNotFoundException $e)
        {
            $controller = new UserErrorController($lang['warning.error'], $lang['forum.error.locked.topic']);
            DispatchManager::redirect($controller);
        }

        // Is the category locked?
        $check_status = $category->get_status();
        // Always unlocked for admins and moderators.
        if ($is_modo)
        {
            $check_status = ForumCategory::STATUS_UNLOCKED;
        }

        if ($check_status == ForumCategory::STATUS_LOCKED)
        { // Locked.
            AppContext::get_response()->redirect(url(HOST . SCRIPT . '?error=c_locked&id=' . $id_get, '', '&') . '#message_helper');
        }

        //Mode anti Flood
        if ($check_time !== false)
        {
            $delay_expire = time() - ContentManagementConfig::load()->get_anti_flood_duration(); // Calculate when the delay ends.
            //Droit de flooder?
            if ($check_time >= $delay_expire && !ForumAuthorizationsService::check_authorizations()->flood()) //Ok
            {
                AppContext::get_response()->redirect( url(HOST . SCRIPT . '?error=flood&id=' . $id_get . '&idt=' . $idt_get, '', '&') . '#message_helper');
            }
        }

        $content = $request->get_postvalue('content', '');

        // Add the message if the topic is not locked.
        if ($topic['status'] != 0 || $is_modo)
        {
            if (!empty($content) && !empty($idt_get) && empty($update)) // New message.
            {
                $last_page = ceil( ($topic['nbr_msg'] + 1) / $config->get_number_messages_per_page() );
                $last_page_rewrite = ($last_page > 1) ? '-' . $last_page : '';
                $last_page = ($last_page > 1) ? '&pt=' . $last_page : '';

                if ($config->are_multiple_posts_allowed() || ForumAuthorizationsService::check_authorizations()->multiple_posts() || $topic['last_user_id'] != AppContext::get_current_user()->get_id())
                {
                    $last_msg_id = $Forumfct->Add_msg($idt_get, $topic['id_category'], $content, $topic['title'], $last_page, $last_page_rewrite);
                }
                else
                {
                    $last_msg_id = $topic['last_msg_id'];
                    $last_page = ceil( $topic['nbr_msg'] / $config->get_number_messages_per_page() );
                    $last_page_rewrite = ($last_page > 1) ? '-' . $last_page : '';
                    $last_page = ($last_page > 1) ? '&pt=' . $last_page : '';

                    $message_content = '';
                    try
                    {
                        $message_content = FormatingHelper::unparse(PersistenceContext::get_querier()->get_column_value(PREFIX . 'forum_msg', 'content', 'WHERE id = :id', ['id' => $topic['last_msg_id']]));
                    }
                    catch (RowNotFoundException $e) {}

                    $now = new Date();

                    if (AppContext::get_current_user()->get_editor() == 'TinyMCE')
                    {
                        $message_content .= '<br /><br />-------------------------------------------<br /><em>' . $lang['forum.edited.on'] . ' ' . $now->format(Date::FORMAT_DAY_MONTH_YEAR_HOUR_MINUTE_TEXT) . '</em><br /><br />' . $content;
                    }
                    else
                    {
                        $message_content .= '

-------------------------------------------
[i]' . $lang['forum.edited.on'] . ' ' . $now->format(Date::FORMAT_DAY_MONTH_YEAR_HOUR_MINUTE_TEXT) . '[/i]

' . $content;
                    }

                    $Forumfct->Update_msg($idt_get, $topic['last_msg_id'], $message_content, $topic['last_user_id']); // Update the message.
                }

                // Redirect after posting.
                AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $idt_get . $last_page, '-' . $idt_get . $last_page_rewrite . '.php', '&') . '#m' . $last_msg_id);
            }
            else
            {
                AppContext::get_response()->redirect(url(HOST . SCRIPT . '?error=incomplete&id=' . $id_get . '&idt=' . $idt_get, '', '&') . '#message_helper');
            }
        }
        else
        {
            AppContext::get_response()->redirect(url(HOST . SCRIPT . '?error=locked&id=' . $id_get . '&idt=' . $idt_get, '', '&') . '#message_helper');
        }
    }
    elseif ($new_get === 'msg' && empty($error_get)) // Edit a message or topic.
    {
        if (!ForumAuthorizationsService::check_authorizations($id_get)->write())
        {
            AppContext::get_response()->redirect(url(HOST . SCRIPT . '?error=c_write&id=' . $id_get, '', '&') . '#message_helper');
        }

        $id_m   = $request->get_getint('idm', 0);
        $update = $request->get_getint('update', false);

        try
        {
            $id_first = PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_msg", 'MIN(id)', 'WHERE idtopic = :idtopic', ['idtopic' => $idt_get]);
        }
        catch (RowNotFoundException $e)
        {
            $error_controller = PHPBoostErrors::unexisting_element();
            DispatchManager::redirect($error_controller);
        }

        if (empty($id_get) || empty($id_first)) // Topic or message does not exist.
        {
            $controller = new UserErrorController($lang['warning.error'], $lang['forum.error.non.existent.topic']);
            DispatchManager::redirect($controller);
        }

        try
        {
            $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['title', 'subtitle', 'type', 'user_id', 'display_msg'], 'WHERE id=:id', ['id' => $idt_get]);
        }
        catch (RowNotFoundException $e)
        {
            $error_controller = PHPBoostErrors::unexisting_element();
            DispatchManager::redirect($error_controller);
        }

        // Edit the entire topic.
        if ($id_first == $id_m)
        {
            $Bread_crumb->add($lang['forum.edit.topic'], '');
            // The message's user ID matches the logged-in user, granting permission.
            $user_id_msg = 0;
            try
            {
                $user_id_msg = PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_msg", 'user_id', 'WHERE id = :id', ['id' => $id_m]);
            }
            catch (RowNotFoundException $e) {}

            $check_auth = false;
            if ($user_id_msg == AppContext::get_current_user()->get_id())
            {
                $check_auth = true;
            }
            elseif ($is_modo)
            {
                $check_auth = true;
            }

            if (!$check_auth)
            {
                $error_controller = PHPBoostErrors::user_not_authorized();
                DispatchManager::redirect($error_controller);
            }

            if ($update && $post_topic)
            {
                $title = $request->get_postvalue('title', '');
                $subtitle = $request->get_postvalue('desc', '');
                $content = $request->get_postvalue('content', '');
                $type = $is_modo ? $request->get_postint('type', 0) : 0;

                if (!empty($title) && !empty($content))
                {
                    $Forumfct->Update_topic($idt_get, $id_m, $title, $subtitle, addslashes($content), $type, $user_id_msg); // Update the topic.

                    // Update the poll along with the topic.
                    $del_poll = $request->get_postbool('del_poll', false);
                    $question = $request->get_postvalue('question', '');
                    if (!empty($question) && !$del_poll) // Save the poll.
                    {
                        // Update the poll if it exists; otherwise, create it.
                        $check_poll = PersistenceContext::get_querier()->count(PREFIX . 'forum_poll', 'WHERE idtopic=:idtopic', ['idtopic' => $idt_get]);

                        $poll_type = $request->get_postint('poll_type', 0);
                        $poll_type = ($poll_type == 0 || $poll_type == 1) ? $poll_type : 0;

                        $answers = [];
                        $nbr_votes = 0;
                        for ($i = 0; $i < 20; $i++)
                        {
                            $answer = str_replace('|', '', $request->get_postvalue('a'.$i, ''));
                            if (!empty($answer))
                            {
                                $answers[$i] = $answer;
                                $nbr_votes++;
                            }
                        }

                        if ($check_poll == 1) // Update.
                        {
                            $Forumfct->Update_poll($idt_get, $question, $answers, $poll_type);
                        }
                        elseif ($check_poll == 0) // Add the poll.
                        {
                            $Forumfct->Add_poll($idt_get, $question, $answers, $nbr_votes, $poll_type);
                        }
                    }
                    elseif ($del_poll && ForumAuthorizationsService::check_authorizations($id_get)->moderation()) // Delete the poll (admins and moderators only).
                    {
                        $Forumfct->Del_poll($idt_get);
                    }

                    // Redirect after posting.
                    AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $idt_get, '-' . $idt_get . '.php', '&'));
                }
                else
                {
                    AppContext::get_response()->redirect('/forum/post' . url('.php?new=msg&idm=' . $id_m . '&id=' . $id_get . '&idt=' . $idt_get . '&errore=incomplete_t', '', '&') . '#message_helper');
                }
            }
            else
            {
                $view = new FileTemplate('forum/forum_post.tpl');
                $view->add_lang($lang);

                $content = '';
                try
                {
                    $content = PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_msg", 'content', 'WHERE id = :id', ['id' => $id_first]);
                }
                catch (RowNotFoundException $e) {}

                // Handle editing errors.
                $get_error_e = $request->get_getvalue('errore', '');
                if ($get_error_e == 'incomplete_t')
                {
                    $view->put('MESSAGE_HELPER', MessageHelper::display($lang['warning.incomplete'], MessageHelper::NOTICE));
                }

                if ($is_modo)
                {
                    $view->put_all([
                        'C_FORUM_POST_TYPE'        => true,
                        'C_NORMAL_TYPE_SELECTED'   => ($topic['type'] == '0'),
                        'C_PINNED_TYPE_SELECTED'   => ($topic['type'] == '1'),
                        'C_ANNOUNCE_TYPE_SELECTED' => ($topic['type'] == '2')
                    ]);
                }

                // Get the associated poll information, if it exists.
                $poll = ['question' => '', 'answers' => '', 'votes' => '', 'type' => ''];
                try
                {
                    $poll = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_poll', ['question', 'answers', 'votes', 'type'], 'WHERE idtopic=:id', ['id' => $idt_get]);
                }
                catch (RowNotFoundException $e) {}

                $array_answer = explode('|', $poll['answers']);
                $array_votes = explode('|', $poll['votes']);

                $tmp_template = new FileTemplate('forum/forum_generic_results.tpl');
                $module_data_path = $tmp_template->get_pictures_data_path();

                // Display the link to toggle the topic's display_msg and allow status editing.
                if ($config->is_message_before_topic_title_displayed() && ($is_modo || AppContext::get_current_user()->get_id() == $topic['user_id']))
                {
                    $img_display = $topic['display_msg'] ? 'fa fa-check success' : 'fa fa-times error';
                    $bottom_view->put_all([
                        'C_DISPLAY_ISSUE_STATUS' => true,
                        'C_DISPLAY_ISSUE_ICON'   => $config->is_message_before_topic_title_icon_displayed(),

                        'ISSUE_ICON'             => $img_display,

                        'L_DEFAULT_ISSUE_STATUS' => $topic['display_msg'] ? $config->get_message_when_topic_is_solved() : $config->get_message_when_topic_is_unsolved(),
                        'L_UNSOLVED_TOPIC'       => $config->get_message_when_topic_is_unsolved(),
                        'L_SOLVED_TOPIC'         => $config->get_message_when_topic_is_solved()
                    ]);
                    $view->put_all([
                        'C_DISPLAY_ISSUE_STATUS' => true,
                        'C_DISPLAY_ISSUE_ICON'   => $config->is_message_before_topic_title_icon_displayed(),

                        'ISSUE_ICON'             => $img_display,

                        'L_DEFAULT_ISSUE_STATUS' => $topic['display_msg'] ? $config->get_message_when_topic_is_solved() : $config->get_message_when_topic_is_unsolved(),
                        'L_UNSOLVED_TOPIC'       => $config->get_message_when_topic_is_unsolved(),
                        'L_SOLVED_TOPIC'         => $config->get_message_when_topic_is_solved()
                    ]);
                }

                // List poll choices (maximum 20).
                $nbr_poll_field = 0;
                foreach ($array_answer as $key => $answer)
                {
                    if (!empty($answer))
                    {
                        $nbr_votes = isset($array_votes[$key]) ? $array_votes[$key] : 0;
                        $view->assign_block_vars('answers_poll', [
                            'ID'        => $nbr_poll_field,
                            'ANSWER'    => stripslashes($answer),
                            'NBR_VOTES' => $nbr_votes,

                            'L_VOTES'   => ($nbr_votes > 1) ? $lang['forum.poll.votes'] : $lang['forum.poll.vote']
                        ]);
                        $nbr_poll_field++;
                    }
                }
                for ($i = $nbr_poll_field; $i < 5; $i++) // Add fields if there are fewer than 5 answers.
                {
                    $view->assign_block_vars('answers_poll', [
                        'ID'     => $i,
                        'ANSWER' => ''
                    ]);
                    $nbr_poll_field++;
                }

                $vars_tpl = [
                    'C_DELETE_POLL'          => $is_modo, // Only moderators can delete a poll.
                    'C_ADD_POLL_FIELD'       => ($nbr_poll_field <= 19),
                    'C_SIMPLE_POLL_SELECTED' => true,
                    'C_DISPLAY_POLL'         => $poll['question'],

                    'FORUM_NAME'             => $config->get_forum_name(),
                    'CATEGORY_NAME'          => $category->get_name(),
                    'TITLE'                  => stripslashes($topic['title']),
                    'DESCRIPTION'            => stripslashes($topic['subtitle']),
                    'CONTENT'                => FormatingHelper::unparse($content),
                    'POLL_QUESTION'          => !empty($poll['question']) ? stripslashes($poll['question']) : '',
                    'MODULE_DATA_PATH'       => $module_data_path,
                    'IDTOPIC'                => $idt_get,
                    'KERNEL_EDITOR'          => $editor->display(),
                    'NBR_POLL_FIELD'         => $nbr_poll_field,

                    'U_ACTION'               => 'post.php' . url('?update=1&amp;new=msg&amp;id=' . $id_get . '&amp;idt=' . $idt_get . '&amp;idm=' . $id_m . '&amp;token=' . AppContext::get_session()->get_token()),
                    'U_CATEGORY'             => 'forum' . url('.php?id=' . $id_get, '-' . $id_get . '.php'),
                    'U_TITLE_T'              => 'topic' . url('.php?id=' . $idt_get, '-' . $idt_get . '.php'),

                    'L_NEW_SUBJECT'          => stripslashes($topic['title']),
                    'L_ACTION'               => $lang['forum.edit.topic'],
                ];

                // Poll answer type.
                if (isset($poll['type']) && $poll['type'] == '0')
                {
                    $view->put('C_SIMPLE_POLL_SELECTED', true);
                }
                elseif (isset($poll['type']) && $poll['type'] == '1')
                {
                    $view->put('C_MULTIPLE_POLL_SELECTED', true);
                }

                $view->put_all($vars_tpl);

                $view->put('FORUM_TOP', $top_view);
                $view->put('FORUM_BOTTOM', $bottom_view);
                $view->display();
            }
        }
        // Otherwise, edit only the message.
        elseif ($id_m > $id_first)
        {
            $Bread_crumb->add($lang['forum.edit.message'], '');
            // The message's user ID matches the logged-in user, granting permission.
            $user_id_msg = 0;
            try
            {
                $user_id_msg = PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_msg", 'user_id', 'WHERE id = :id', ['id' => $id_m]);
            }
            catch (RowNotFoundException $e) {}

            $check_auth = false;
            if ($user_id_msg == AppContext::get_current_user()->get_id())
            {
                $check_auth = true;
            }
            elseif ($is_modo)
            {
                $check_auth = true;
            }

            if (!$check_auth) // Not authorized!
            {
                $error_controller = PHPBoostErrors::user_not_authorized();
                DispatchManager::redirect($error_controller);
            }

            if ($update && $request->get_postbool('edit_msg', false))
            {
                $content = $request->get_postvalue('content', '');
                if (!empty($content))
                {
                    $nbr_msg_before = $Forumfct->Update_msg($idt_get, $id_m, addslashes($content), $user_id_msg);

                    // Calculate the page containing the message.
                    $msg_page = ceil( ($nbr_msg_before + 1) / $config->get_number_messages_per_page() );
                    $msg_page_rewrite = ($msg_page > 1) ? '-' . $msg_page : '';
                    $msg_page = ($msg_page > 1) ? '&pt=' . $msg_page : '';

                    // Redirect after editing.
                    AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $idt_get . $msg_page, '-' . $idt_get .  $msg_page_rewrite . '.php', '&') . '#m' . $id_m);
                }
                else
                {
                    AppContext::get_response()->redirect('/forum/post' . url('.php?new=msg&idm=' . $id_m . '&id=' . $id_get . '&idt=' . $idt_get . '&errore=incomplete', '', '&') . '#message_helper');
                }
            }
            else
            {
                $view = new FileTemplate('forum/forum_edit_msg.tpl');
                $view->add_lang($lang);

                $content = '';
                try
                {
                    $content = PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_msg", 'content', 'WHERE id = :id', ['id' => $id_m]);
                }
                catch (RowNotFoundException $e) {}

                // Handle editing errors.
                $get_error_e = $request->get_getvalue('errore', '');
                if ($get_error_e == 'incomplete')
                {
                    $view->put('MESSAGE_HELPER', MessageHelper::display($lang['warning.incomplete'], MessageHelper::NOTICE));
                }

                $vars_tpl = [
                    'P_UPDATE'       => url('?update=1&amp;new=msg&amp;id=' . $id_get . '&amp;idt=' . $idt_get . '&amp;idm=' . $id_m),
                    'FORUM_NAME'     => $config->get_forum_name(),
                    'CATEGORY_NAME'  => $category->get_name(),
                    'DESCRIPTION'    => stripslashes($topic['subtitle']),
                    'CONTENT'        => FormatingHelper::unparse($content),
                    'KERNEL_EDITOR'  => $editor->display(),
                    'TITLE_T'        => stripslashes($topic['title']),

                    'U_ACTION'       => 'post.php' . url('?update=1&amp;new=msg&amp;id=' . $id_get . '&amp;idt=' . $idt_get . '&amp;idm=' . $id_m . '&amp;token=' . AppContext::get_session()->get_token()),
                    'U_CATEGORY'     => 'forum' . url('.php?id=' . $id_get, '-' . $id_get . '.php'),
                    'U_TITLE_T'      => 'topic' . url('.php?id=' . $idt_get, '-' . $idt_get . '.php'),

                    'L_NEW_SUBJECT'  => stripslashes($topic['title']),
                ];

                $view->put_all($vars_tpl);

                $view->put('FORUM_TOP', $top_view);
                $view->put('FORUM_BOTTOM', $bottom_view);
                $view->display();
            }
        }
    }
    elseif (!empty($error_get) && (!empty($idt_get) || !empty($id_get)))
    {
        if (!empty($id_get) && !empty($idt_get) && ($error_get === 'flood' || $error_get === 'incomplete' || $error_get === 'locked'))
        {
            try
            {
                $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['id_category', 'title', 'subtitle'], 'WHERE id=:id', ['id' => $idt_get]);
            }
            catch (RowNotFoundException $e)
            {
                $error_controller = PHPBoostErrors::unexisting_element();
                DispatchManager::redirect($error_controller);
            }
            if (empty($topic['id_category'])) //Topic inexistant.
            {
                $controller = new UserErrorController($lang['warning.error'],
                    $lang['forum.error.non.existent.topic']);
                DispatchManager::redirect($controller);
            }

            $view = new FileTemplate('forum/forum_edit_msg.tpl');
            $view->add_lang($lang);

            // Handle errors.
            $type = MessageHelper::NOTICE;
            switch ($error_get)
            {
                case 'flood':
                $errstr = $lang['warning.flood'];
                $type = MessageHelper::WARNING;
                break;
                case 'incomplete':
                $errstr = $lang['warning.incomplete'];
                $type = MessageHelper::NOTICE;
                break;
                case 'locked':
                $errstr = $lang['forum.error.locked.topic'];
                $type = MessageHelper::WARNING;
                break;
                default:
                $errstr = '';
            }
            if (!empty($errstr))
            {
                $view->put('MESSAGE_HELPER', MessageHelper::display($errstr, $type));
            }

            $vars_tpl = [
                'P_UPDATE'       => '',
                'FORUM_NAME'     => $config->get_forum_name(),
                'CATEGORY_NAME'  => $category->get_name(),
                'DESCRIPTION'    => stripslashes($topic['subtitle']),
                'KERNEL_EDITOR'  => $editor->display(),
                'TITLE_T'        => stripslashes($topic['title']),

                'U_ACTION'       => 'post.php' . url('?new=n_msg&amp;idt=' . $idt_get . '&amp;id=' . $id_get . '&amp;token=' . AppContext::get_session()->get_token()),
                'U_CATEGORY'     => 'forum' . url('.php?id=' . $id_get, '-' . $id_get . '.php'),
                'U_TITLE_T'      => 'topic' . url('.php?id=' . $idt_get, '-' . $idt_get . '.php'),

                'L_NEW_SUBJECT'  => stripslashes($topic['title']),
            ];
        }
        elseif (!empty($id_get) && ($error_get === 'c_locked' || $error_get === 'c_write' || $error_get === 'incomplete_t' || $error_get === 'false_t'))
        {
            $view = new FileTemplate('forum/forum_post.tpl');
            $view->add_lang($lang);


            if (ForumAuthorizationsService::check_authorizations($id_get)->moderation())
            {
                $view->put_all([
                    'C_FORUM_POST_TYPE' => true,
                    'C_NORMAL_TYPE_SELECTED' => true
                ]);
            }

            // Handle errors.
            $type = MessageHelper::NOTICE;
            switch ($error_get)
            {
                case 'flood_t':
                $errstr = $lang['warning.flood'];
                $type = MessageHelper::WARNING;
                break;
                case 'incomplete_t':
                $errstr = $lang['warning.incomplete'];
                $type = MessageHelper::NOTICE;
                break;
                case 'c_locked':
                $errstr = $lang['forum.error.locked.category'];
                $type = MessageHelper::WARNING;
                break;
                case 'c_write':
                $errstr = $lang['forum.error.category.right'];
                $type = MessageHelper::WARNING;
                break;
                default:
                $errstr = '';
            }
            if (!empty($errstr))
            {
                $view->put('MESSAGE_HELPER', MessageHelper::display($errstr, $type));
            }

            // List poll choices (maximum 20).
            $nbr_poll_field = 0;
            for ($i = 0; $i < 5; $i++)
            {
                $view->assign_block_vars('answers_poll', [
                    'ID'     => $i,
                    'ANSWER' => ''
                ]);
                $nbr_poll_field++;
            }

            $vars_tpl = [
                'C_ADD_POLL_FIELD'       => true,
                'C_SIMPLE_POLL_SELECTED' => true,
                'C_DISPLAY_POLL'         => false,

                'FORUM_NAME'             => $config->get_forum_name(),
                'CATEGORY_NAME'          => $category->get_name(),
                'TITLE'                  => '',
                'IDTOPIC'                => 0,
                'KERNEL_EDITOR'          => $editor->display(),
                'NBR_POLL_FIELD'         => $nbr_poll_field,

                'U_ACTION'               => 'post.php' . url('?new =topic&amp;id=' . $id_get . '&amp;token=' . AppContext::get_session()->get_token()),
                'U_CATEGORY'             => 'forum' . url('.php?id=' . $id_get, '-' . $id_get . '.php'),
                'U_TITLE_T'              => 'post' . url('.php?new=topic&amp;id=' . $id_get),

                'L_ACTION'               => $lang['forum.new.topic'],
            ];
        }
        else
        {
            $controller = PHPBoostErrors::unknow();
            DispatchManager::redirect($controller);
        }

        $view->put_all($vars_tpl);

        $view->put('FORUM_TOP', $top_view);
        $view->put('FORUM_BOTTOM', $bottom_view);
        $view->display();
    }
    else
    {
        $controller = PHPBoostErrors::unknow();
        DispatchManager::redirect($controller);
    }
}
else
{
    $error_controller = PHPBoostErrors::user_not_authorized();
    DispatchManager::redirect($error_controller);
}

require_once(PATH_TO_ROOT . '/kernel/footer.php');

?>
