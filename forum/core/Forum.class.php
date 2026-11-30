<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Regis VIARRE <crowkait@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 2.0 - 2007 12 10
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      mipel <mipel@phpboost.com>
 * @author      ph-7 <me@ph7.me>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

define('NO_HISTORY', false);
define('FORUM_EMAIL_TRACKING', 1);
define('FORUM_PM_TRACKING', 2);

class Forum
{
    // Adds a message.
    function Add_msg(int $idtopic, int $id_category, string $content, string $title, int $last_page, string $last_page_rewrite, bool $new_topic = false): int
    {
        $last_timestamp = time();
        $properties = [
            'idtopic'        => $idtopic,
            'user_id'        => AppContext::get_current_user()->get_id(),
            'content'        => FormatingHelper::strparse($content),
            'timestamp'      => $last_timestamp,
            'timestamp_edit' => 0,
            'user_id_edit'   => 0,
            'user_ip'        => AppContext::get_request()->get_ip_address()
        ];

        $lang = LangLoader::get_all_langs('forum');
        ##### Message insertion #####
        $result = PersistenceContext::get_querier()->insert(PREFIX . 'forum_msg', $properties);
        $last_msg_id = $result->get_last_inserted_id();

        //Topic
        PersistenceContext::get_querier()->inject("UPDATE " . PREFIX . "forum_topics SET " . ($new_topic ? '' : 'nbr_msg = nbr_msg + 1, ') . "last_user_id = '" . AppContext::get_current_user()->get_id() . "', last_msg_id = '" . $last_msg_id . "', last_timestamp = '" . $last_timestamp . "' WHERE id = '" . $idtopic . "'");

        //Updates the last_topic_id in the category in which the message was posted and its parents
        $categories = array_keys(CategoriesService::get_categories_manager('forum')->get_parents($id_category, true));
        PersistenceContext::get_querier()->update(ForumSetup::$forum_cats_table, ['last_topic_id' => $idtopic], 'WHERE id IN :categories_id', ['categories_id' => $categories]);

        //Updates the member's number of messages.
        PersistenceContext::get_querier()->inject("UPDATE " . DB_TABLE_MEMBER . " SET posted_msg = posted_msg + 1 WHERE user_id = '" . AppContext::get_current_user()->get_id() . "'");

        //Marks the topic as read.
        mark_topic_as_read($idtopic, $last_msg_id, $last_timestamp);

        ##### Topic tracking management (PM/mail) #####
        if (!$new_topic)
        {
            //Message preceding this new message.
            $previous_msg_id = 0;
            try
            {
                $previous_msg_id = PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_msg", 'MAX(id)', 'WHERE idtopic = :idtopic AND id < :id', ['idtopic' => $idtopic, 'id' => $last_msg_id]);
            }
            catch (RowNotFoundException $e) {}

            $title_subject = TextHelper::html_entity_decode($title);
            $title_subject_pm = $title_subject;
            if (AppContext::get_current_user()->get_id() > 0)
            {
                $pseudo = '';
                try
                {
                    $pseudo = PersistenceContext::get_querier()->get_column_value(DB_TABLE_MEMBER, 'display_name', 'WHERE user_id = :id', ['id' => AppContext::get_current_user()->get_id()]);
                }
                catch (RowNotFoundException $e) {}

                $pseudo_pm = '<a href="'. UserUrlBuilder::profile(AppContext::get_current_user()->get_id())->rel() .'" class="offload">' . $pseudo . '</a>';
            }
            else
            {
                $pseudo = $lang['user.guest'];
                $pseudo_pm = $lang['user.guest'];
            }
            $next_msg_link = '/forum/topic' . url('.php?id=' . $idtopic . $last_page, '-' . $idtopic . $last_page_rewrite . '.php') . ($previous_msg_id ? '#m' . $previous_msg_id : '');

            $content_manager = AppContext::get_content_formatting_service()->get_default_factory();
            $parser = $content_manager->get_parser();
            $parser->set_content($content);
            $parser->parse();

            $preview_content = $parser->get_content();

            //Retrieves the members tracking the topic.
            $result = PersistenceContext::get_querier()->select("
                SELECT m.user_id, m.display_name, m.email, tr.pm, tr.mail, v.last_view_id
                FROM " . PREFIX . "forum_track tr
                LEFT JOIN " . DB_TABLE_MEMBER . " m ON m.user_id = tr.user_id
                LEFT JOIN " . PREFIX . "forum_view v ON v.idtopic = :idtopic AND v.user_id = tr.user_id
                WHERE tr.idtopic = :idtopic AND v.last_view_id IS NOT NULL AND m.user_id != :user_id
                ", [
                    'idtopic' => $idtopic,
                    'user_id' => AppContext::get_current_user()->get_id()
                ]
            );

            while ($row = $result->fetch())
            {
                //Sends a mail to those whose last_view_id is the previous message.
                if ($row['last_view_id'] == $previous_msg_id && $row['mail'] == '1')
                {
                    $mail_content = FormatingHelper::second_parse($preview_content);
                    AppContext::get_mail_service()->send_from_properties(
                        $row['email'],
                        $lang['forum.email.title.new.post'],
                        nl2br(sprintf($lang['forum.email.new.post'], $row['display_name'], $title_subject, AppContext::get_current_user()->get_display_name(), $mail_content, '<a href="' . HOST . DIR . $next_msg_link . '">' . $next_msg_link . '</a>', '<a href="' . HOST . DIR . '/forum/action.php?ut=' . $idtopic . '&trt=1">' . HOST . DIR . '/forum/action.php?ut=' . $idtopic . '&trt=1</a>', 1))
                    );
                }

                //Sends a PM to those whose last_view_id is the previous message.
                if ($row['last_view_id'] == $previous_msg_id && $row['pm'] == '1')
                {
                    $content = sprintf($lang['forum.email.new.post'], $row['display_name'], $title_subject_pm, AppContext::get_current_user()->get_display_name(), $preview_content, '<a href="' . $next_msg_link . '">' . $next_msg_link . '</a>', '<a href="/forum/action.php?ut=' . $idtopic . '&trt=2">/forum/action.php?ut=' . $idtopic . '&trt=2</a>');

                    PrivateMsg::start_conversation(
                        $row['user_id'],
                        $lang['forum.email.title.new.post'],
                        nl2br($content),
                        '-1',
                        PrivateMsg::SYSTEM_PM
                    );
                }
            }
            $result->dispose();

            HooksService::execute_hook_action('add', 'forum', array_merge($properties, ['id' => $last_msg_id, 'title' => $title, 'url' => Url::to_rel($next_msg_link)]));
        }

        forum_generate_feeds(); //Regenerates the RSS feed.
        ForumCategoriesCache::invalidate();

        return $last_msg_id;
    }

    //Adds a topic.
    function Add_topic(int $id_category, string $title, string $subtitle, string $content, string $type): array
    {
        $properties = [
            'id_category'    => $id_category,
            'title'          => $title,
            'subtitle'       => $subtitle,
            'user_id'        => AppContext::get_current_user()->get_id(),
            'nbr_msg'        => 1,
            'nbr_views'      => 0,
            'last_user_id'   => AppContext::get_current_user()->get_id(),
            'last_msg_id'    => 0,
            'last_timestamp' => time(),
            'first_msg_id'   => 0,
            'type'           => $type,
            'status'         => 1,
            'aprob'          => 0,
            'display_msg'    => 0
        ];

        $result = PersistenceContext::get_querier()->insert(PREFIX . "forum_topics", $properties);
        $last_topic_id = $result->get_last_inserted_id(); //Last inserted topic

        $last_msg_id = $this->Add_msg($last_topic_id, $id_category, $content, $title, 0, 0, true); //Inserts the message.
        PersistenceContext::get_querier()->update(PREFIX . 'forum_topics', ['first_msg_id' => $last_msg_id], 'WHERE id=:id', ['id' => $last_topic_id]);

        forum_generate_feeds(); //Regenerates the feeds
        ForumCategoriesCache::invalidate();

        $topic_url = ServerEnvironmentConfig::load()->is_url_rewriting_enabled()
            ? '/forum/-' . $last_topic_id . '-' . Url::encode_rewrite($title) . '.php'
            : '/forum/topic.php?id=' . $last_topic_id;
        HooksService::execute_hook_action('forum_add_topic', 'forum', array_merge($properties, ['id' => $last_topic_id, 'url' => Url::to_rel($topic_url)]));

        return [$last_topic_id, $last_msg_id];
    }

    //Edits a message.
    function Update_msg(int $idtopic, int $idmsg, string $content, int $user_id_msg, bool $history = true): int
    {
        $config = ForumConfig::load();

        // Edit marker for the message?
        $edit_mark = (!ForumAuthorizationsService::check_authorizations()->hide_edition_mark()) ? ", timestamp_edit = '" . time() . "', user_id_edit = '" . AppContext::get_current_user()->get_id() . "'" : '';
        PersistenceContext::get_querier()->inject("UPDATE " . PREFIX . "forum_msg SET content = '" . FormatingHelper::strparse($content) . "'" . $edit_mark . " WHERE id = '" . $idmsg . "'");

        $last_timestamp = time();
        //Updates the date of the topic's last message to mark the message as unread for the other members
        PersistenceContext::get_querier()->update(PREFIX . "forum_topics", ['last_timestamp' => $last_timestamp], 'WHERE id = :idtopic', ['idtopic' => $idtopic]);

        //Retrieves the category ID of the topic.
        $topic_id_category = 0;
        try
        {
            $topic_id_category = PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_topics", 'id_category', 'WHERE id=:id', ['id' => $idtopic]);
        }
        catch (RowNotFoundException $e) {}

        //Updates the last_topic_id in the category in which the message was posted and its parents
        $categories = array_keys(CategoriesService::get_categories_manager('forum')->get_parents($topic_id_category, true));
        PersistenceContext::get_querier()->update(ForumSetup::$forum_cats_table, ['last_topic_id' => $idtopic], 'WHERE id IN :categories_id', ['categories_id' => $categories]);

        //Deletes the read-message markers for this message.
        PersistenceContext::get_querier()->delete(PREFIX . 'forum_view', 'WHERE idtopic=:id AND last_view_id=:id_message', ['id' => $idtopic, 'id_message' => $idmsg]);

        //Marks the topic as read for the poster
        mark_topic_as_read($idtopic, $idmsg, $last_timestamp);

        $nbr_msg_before = PersistenceContext::get_querier()->count(PREFIX . "forum_msg", 'WHERE idtopic = :idtopic AND id < :id', ['idtopic' => $idtopic, 'id' => $idmsg]);

        //Computes the page on which the message is located.
        $msg_page = ceil( ($nbr_msg_before + 1) / $config->get_number_messages_per_page() );
        $msg_page_rewrite = ($msg_page > 1) ? '-' . $msg_page : '';
        $msg_page = ($msg_page > 1) ? '&pt=' . $msg_page : '';

        //Inserts the action into the history.
        if (AppContext::get_current_user()->get_id() != $user_id_msg && $history)
        {
            forum_history_collector(H_EDIT_MSG, $user_id_msg, 'topic' . url('.php?id=' . $idtopic . $msg_page, '-' . $idtopic .  $msg_page_rewrite . '.php', '&') . '#m' . $idmsg);
        }

        try
        {
            $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['id', 'user_id', 'id_category', 'title', 'subtitle', 'nbr_msg', 'last_msg_id', 'first_msg_id', 'last_timestamp', 'status', 'display_msg'], 'WHERE id=:id', ['id' => $idtopic]);
        }
        catch (RowNotFoundException $e)
        {
            $topic = [];
        }

        HooksService::execute_hook_action('edit', 'forum', array_merge($topic, ['id' => $idmsg, 'content' => FormatingHelper::strparse($content), 'idtopic' => $idtopic, 'url' => Url::to_rel('/forum/topic' . url('.php?id=' . $idtopic . $msg_page, '-' . $idtopic .  $msg_page_rewrite . '.php', '&') . '#m' . $idmsg)]));

        return $nbr_msg_before;
    }

    //Edits a topic.
    function Update_topic(int $idtopic, int $idmsg, string $title, string $subtitle, string $content, string $type, int $user_id_msg): void
    {
        $properties = [
            'title'    => $title,
            'subtitle' => $subtitle,
            'type'     => $type
        ];

        //Updates the topic.
        PersistenceContext::get_querier()->update(PREFIX . 'forum_topics', $properties, 'WHERE id=:id', ['id' => $idtopic]);
        //Updates the content of the topic's first message.
        $this->Update_msg($idtopic, $idmsg, $content, $user_id_msg, NO_HISTORY);

        //Inserts the action into the history.
        if (AppContext::get_current_user()->get_id() != $user_id_msg)
        {
            forum_history_collector(H_EDIT_TOPIC, $user_id_msg, 'topic' . url('.php?id=' . $idtopic, '-' . $idtopic . '.php', '&'));
        }
        $topic = [];
        try
        {
            $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['id', 'user_id', 'id_category', 'title', 'subtitle', 'nbr_msg', 'last_msg_id', 'first_msg_id', 'last_timestamp', 'status', 'display_msg'], 'WHERE id=:id', ['id' => $idtopic]);
        }
        catch (RowNotFoundException $e) {}

        $hook_url = ServerEnvironmentConfig::load()->is_url_rewriting_enabled() ? 'topic-' . $idtopic . '-' . Url::encode_rewrite($title) . '.php' : 'topic.php?id=' . $idtopic;
        HooksService::execute_hook_action('forum_edit_topic', 'forum', array_merge($topic, ['url' => Url::to_rel('/forum/' . $hook_url)]));
    }

    //Deletes a message.
    function Del_msg(int $idmsg, int $idtopic, int $id_category, int $first_msg_id, int $last_msg_id, int $last_timestamp, int $msg_user_id): array
    {
        $config = ForumConfig::load();

        if ($first_msg_id != $idmsg) //Deleting a message.
        {
            //Counts the number of messages of the topic before the deleted ID.
            $nbr_msg = PersistenceContext::get_querier()->count(PREFIX . "forum_msg", 'WHERE idtopic = :idtopic AND id < :id', ['idtopic' => $idtopic, 'id' => $idmsg]);
            //Deletes the requested message.
            PersistenceContext::get_querier()->delete(PREFIX . 'forum_msg', 'WHERE id=:id', ['id' => $idmsg]);
            //Updates the forum_topics table.
            $actual_nbr_msg = 0;
            try
            {
                $actual_nbr_msg = PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_topics", 'nbr_msg', 'WHERE id=:id', ['id' => $idtopic]);
            }
            catch (RowNotFoundException $e) {}

            if (!empty($actual_nbr_msg))
            {
                PersistenceContext::get_querier()->inject("UPDATE " . PREFIX . "forum_topics SET nbr_msg = nbr_msg - 1 WHERE id = '" . $idtopic . "'");
            }
            //Retrieves the message preceding the deleted one in order to redirect to the right anchor.
            $previous_msg_id = 0;
            try
            {
                $previous_msg_id = PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_msg" , 'id', 'WHERE idtopic = :idtopic AND id < :id ORDER BY timestamp DESC LIMIT 1', ['idtopic' => $idtopic, 'id' => $idmsg]);
            }
            catch (RowNotFoundException $e) {}

            $id_before_last = [];

            if ($last_msg_id == $idmsg) //Updates the last posted message in the topics list.
            {
                //Looks up the info about the second-to-last message in order to update the forum_topics table.
                try
                {
                    $id_before_last = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_msg', ['user_id', 'timestamp'], 'WHERE id=:id', ['id' => $previous_msg_id]);
                }
                catch (RowNotFoundException $e)
                {
                    $error_controller = PHPBoostErrors::unexisting_element();
                    DispatchManager::redirect($error_controller);
                }

                PersistenceContext::get_querier()->update(PREFIX . 'forum_topics', ['last_user_id' => $id_before_last['user_id'], 'last_msg_id' => $previous_msg_id, 'last_timestamp' => $id_before_last['timestamp']], 'WHERE id=:id', ['id' => $idtopic]);

                //Now updates the last_topic_id in the categories.
                $this->Update_last_topic_id($id_category);
            }

            //Removes one message from the member.
            $user_posted_msg_number = 0;
            try
            {
                $user_posted_msg_number = PersistenceContext::get_querier()->get_column_value(DB_TABLE_MEMBER, 'posted_msg', 'WHERE user_id=:id', ['id' => $msg_user_id]);
            }
            catch (RowNotFoundException $e) {}

            if (!empty($user_posted_msg_number))
            {
                PersistenceContext::get_querier()->inject("UPDATE " . DB_TABLE_MEMBER . " SET posted_msg = posted_msg - 1 WHERE user_id = '" . $msg_user_id . "'");
            }

            //Updates the last message read by the members.
            PersistenceContext::get_querier()->update(PREFIX . 'forum_view', ['last_view_id' => $previous_msg_id], 'WHERE last_view_id=:id', ['id' => $idmsg]);

            //Marks the topic as read if it is the last message of the topic.
            if ($last_msg_id == $idmsg)
            {
                mark_topic_as_read($idtopic, $previous_msg_id, $last_timestamp);
            }

            //Inserts the action into the history.
            if ($msg_user_id != AppContext::get_current_user()->get_id())
            {
                //Computes the page on which the message is located.
                $msg_page = ceil($nbr_msg / $config->get_number_messages_per_page());
                $msg_page_rewrite = ($msg_page > 1) ? '-' . $msg_page : '';
                $msg_page = ($msg_page > 1) ? '&pt=' . $msg_page : '';
                forum_history_collector(H_DELETE_MSG, $msg_user_id, 'topic' . url('.php?id=' . $idtopic . $msg_page, '-' . $idtopic .  $msg_page_rewrite . '.php', '&') . '#m' . $previous_msg_id);
            }
            else
            {
                $msg_page = $msg_page_rewrite = '';
            }
            forum_generate_feeds(); //Regenerates the feeds
            ForumCategoriesCache::invalidate();

            try
            {
                $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['id', 'user_id', 'id_category', 'title', 'subtitle', 'nbr_msg', 'last_msg_id', 'first_msg_id', 'last_timestamp', 'status', 'display_msg'], 'WHERE id=:id', ['id' => $idtopic]);
            }
            catch (RowNotFoundException $e)
            {
                $topic = [];
            }

            HooksService::execute_hook_action('delete', 'forum', array_merge($topic, ['id' => $idmsg, 'idtopic' => $idtopic, 'id_category' => $id_category, 'msg_user_id' => $msg_user_id, 'url' => Url::to_rel('/forum/topic' . url('.php?id=' . $idtopic . $msg_page, '-' . $idtopic .  $msg_page_rewrite . '.php', '&') . '#m' . $previous_msg_id)]));

            return [$nbr_msg, $previous_msg_id];
        }
        return [false, false];
    }

    //Deletes a topic.
    function Del_topic(int $idtopic, bool $generate_rss = true): void
    {
        $topic = [];
        try
        {
            $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['title', 'id_category', 'user_id'], 'WHERE id=:id', ['id' => $idtopic]);
        }
        catch (RowNotFoundException $e)
        {
            $error_controller = PHPBoostErrors::unexisting_element();
            DispatchManager::redirect($error_controller);
        }

        $topic['user_id'] = (int)$topic['user_id'];

        //We do not remove messages from the members who posted in the topic => too many queries.
        //Counts the number of messages of the topic.
        $nbr_msg = PersistenceContext::get_querier()->count(PREFIX . "forum_msg", 'WHERE idtopic = :idtopic', ['idtopic' => $idtopic]);
        $nbr_msg = !empty($nbr_msg) ? NumberHelper::numeric($nbr_msg) : 1;

        //Deletes the topic and its messages.
        PersistenceContext::get_querier()->delete(PREFIX . 'forum_msg', 'WHERE idtopic=:id', ['id' => $idtopic]);
        PersistenceContext::get_querier()->delete(PREFIX . 'forum_topics', 'WHERE id=:id', ['id' => $idtopic]);
        PersistenceContext::get_querier()->delete(PREFIX . 'forum_poll', 'WHERE idtopic=:id', ['id' => $idtopic]);

        //Now updates the last_topic_id in the categories.
        $this->Update_last_topic_id($topic['id_category']);

        //Topic deleted, now deletes the read-message markers for this topic.
        PersistenceContext::get_querier()->delete(PREFIX . 'forum_view', 'WHERE idtopic=:id', ['id' => $idtopic]);

        //Deletes the alert.
        $this->Del_alert_topic($idtopic);

        //Inserts the action into the history.
        if ($topic['user_id'] != AppContext::get_current_user()->get_id())
        {
            forum_history_collector(H_DELETE_TOPIC, $topic['user_id'], 'forum' . url('.php?id=' . $topic['id_category'], '-' . $topic['id_category'] . '.php', '&'));
        }

        if ($generate_rss)
        {
            forum_generate_feeds(); //Regenerates the feeds
        }

        ForumCategoriesCache::invalidate();

        HooksService::execute_hook_action('forum_delete_topic', 'forum', array_merge($topic, ['id' => $idtopic]));
    }

    //Tracks a topic.
    function Track_topic(int $idtopic, int $tracking_type = 0): void
    {
        $config = ForumConfig::load();

        list($mail, $pm, $track) = [0, 0, 0];
        if ($tracking_type == 0)
        {
            $track = '1';
        }
        elseif ($tracking_type == 1)
        {
            $mail = '1';
        }
        elseif ($tracking_type == 2)
        {
            $pm = '1';
        }

        $exist = PersistenceContext::get_querier()->count(PREFIX . 'forum_track', 'WHERE user_id = :user_id AND idtopic = :idtopic', ['user_id' => AppContext::get_current_user()->get_id(), 'idtopic' => $idtopic]);
        if ($exist == 0)
        {
            PersistenceContext::get_querier()->insert(PREFIX . "forum_track", ['idtopic' => $idtopic, 'user_id' => AppContext::get_current_user()->get_id(), 'track' => $track, 'pm' => $pm, 'mail' => $mail]);
        }
        elseif ($tracking_type == 0)
        {
            PersistenceContext::get_querier()->update(PREFIX . "forum_track", ['track' => 1], 'WHERE idtopic = :idtopic AND user_id = :user_id', ['idtopic' => $idtopic , 'user_id' => AppContext::get_current_user()->get_id()]);
        }
        elseif ($tracking_type == 1)
        {
            PersistenceContext::get_querier()->update(PREFIX . "forum_track", ['mail' => 1], 'WHERE idtopic = :idtopic AND user_id = :user_id', ['idtopic' => $idtopic , 'user_id' => AppContext::get_current_user()->get_id()]);
        }
        elseif ($tracking_type == 2)
        {
            PersistenceContext::get_querier()->update(PREFIX . "forum_track", ['pm' => 1], 'WHERE idtopic = :idtopic AND user_id = :user_id', ['idtopic' => $idtopic , 'user_id' => AppContext::get_current_user()->get_id()]);
        }

        //Limit of tracked topics?
        if (!ForumAuthorizationsService::check_authorizations()->unlimited_topics_tracking())
        {
            $tracked_topics_number = 0;
            //Retrieves the ID of the oldest topic allowed by the tracked-topics limit.
            try
            {
                $tracked_topics_number = PersistenceContext::get_querier()->select_single_row_query("
                    SELECT COUNT(*) as number
                    FROM " . PREFIX . "forum_track
                    WHERE user_id = :user_id
                    ORDER BY id DESC
                    LIMIT " . $config->get_max_topic_number_in_favorite()
                    , [
                        'user_id' => AppContext::get_current_user()->get_id()
                    ]
                );
            } catch (RowNotFoundException $e) {}

            //Deletes the tracked topics exceeding the maximum allowed number.
            if (!empty($tracked_topics_number))
            {
                PersistenceContext::get_querier()->delete(PREFIX . 'forum_track', 'WHERE user_id=:id  AND id < :number', ['id' => AppContext::get_current_user()->get_id(), 'number' => $tracked_topics_number['number']]);
            }
        }
    }

    //Removes the tracking of a topic.
    function Untrack_topic(int $idtopic, int $tracking_type = 0): void
    {
        $info = [];
        if ($tracking_type == 1) //By mail
        {
            try
            {
                $info = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_track', ["pm", "track"], 'WHERE user_id=:user_id AND idtopic=:idtopic', ['user_id' => AppContext::get_current_user()->get_id(), 'idtopic' => $idtopic]);
            }
            catch (RowNotFoundException $e)
            {
                $error_controller = PHPBoostErrors::unexisting_element();
                DispatchManager::redirect($error_controller);
            }

            if ($info['track'] == 0 && $info['pm'] == 0)
            {
                PersistenceContext::get_querier()->delete(PREFIX . 'forum_track', 'WHERE idtopic=:id AND user_id =:user_id', ['id' => $idtopic, 'user_id' => AppContext::get_current_user()->get_id()]);
            }
            else
            {
                PersistenceContext::get_querier()->update(PREFIX . "forum_track", ['mail' => 0], 'WHERE idtopic = :idtopic AND user_id = :user_id', ['idtopic' => $idtopic , 'user_id' => AppContext::get_current_user()->get_id()]);
            }
        }
        elseif ($tracking_type == 2) //By PM
        {
            try
            {
                $info = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_track', ["mail", "track"], 'WHERE user_id=:user_id AND idtopic=:idtopic', ['user_id' => AppContext::get_current_user()->get_id(), 'idtopic' => $idtopic]);
            }
            catch (RowNotFoundException $e)
            {
                $error_controller = PHPBoostErrors::unexisting_element();
                DispatchManager::redirect($error_controller);
            }

            if ($info['mail'] == 0 && $info['track'] == 0)
            {
                PersistenceContext::get_querier()->delete(PREFIX . 'forum_track', 'WHERE idtopic=:id AND user_id =:user_id', ['id' => $idtopic, 'user_id' => AppContext::get_current_user()->get_id()]);
            }
            else
            {
                PersistenceContext::get_querier()->update(PREFIX . "forum_track", ['pm' => 0], 'WHERE idtopic = :idtopic AND user_id = :user_id', ['idtopic' => $idtopic , 'user_id' => AppContext::get_current_user()->get_id()]);
            }
        }
        else //Tracking
        {
            try
            {
                $info = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_track', ["mail", "pm"], 'WHERE user_id=:user_id AND idtopic=:idtopic', ['user_id' => AppContext::get_current_user()->get_id(), 'idtopic' => $idtopic]);
            }
            catch (RowNotFoundException $e)
            {
                $error_controller = PHPBoostErrors::unexisting_element();
                DispatchManager::redirect($error_controller);
            }

            if ($info['mail'] == 0 && $info['pm'] == 0)
            {
                PersistenceContext::get_querier()->delete(PREFIX . 'forum_track', 'WHERE idtopic=:id AND user_id =:user_id', ['id' => $idtopic, 'user_id' => AppContext::get_current_user()->get_id()]);
            }
            else
            {
                PersistenceContext::get_querier()->update(PREFIX . "forum_track", ['track' => 0], 'WHERE idtopic = :idtopic AND user_id = :user_id', ['idtopic' => $idtopic , 'user_id' => AppContext::get_current_user()->get_id()]);
            }
        }
    }

    //Locks a topic.
    function Lock_topic(int $idtopic): void
    {
        PersistenceContext::get_querier()->update(PREFIX . "forum_topics", ['status' => 0], 'WHERE id = :id', ['id' => $idtopic]);

        //Inserts the action into the history.
        forum_history_collector(H_LOCK_TOPIC, 0, 'topic' . url('.php?id=' . $idtopic, '-' . $idtopic . '.php', '&'));

        try
        {
            $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['id', 'user_id', 'id_category', 'title', 'subtitle', 'nbr_msg', 'last_msg_id', 'first_msg_id', 'last_timestamp', 'status', 'display_msg'], 'WHERE id=:id', ['id' => $idtopic]);
        }
        catch (RowNotFoundException $e)
        {
            $topic = [];
        }

        if (!empty($topic))
        {
            HooksService::execute_hook_action('forum_lock_topic', 'forum', array_merge($topic, ['url' => Url::to_rel('/forum/topic' . url('.php?id=' . $idtopic, '-' . $idtopic . '-' . Url::encode_rewrite($topic['title']) . '.php'))]));
        }
    }

    //Unlocks a topic.
    function Unlock_topic(int $idtopic): void
    {
        PersistenceContext::get_querier()->update(PREFIX . "forum_topics", ['status' => 1], 'WHERE id = :id', ['id' => $idtopic]);

        //Inserts the action into the history.
        forum_history_collector(H_UNLOCK_TOPIC, 0, 'topic' . url('.php?id=' . $idtopic, '-' . $idtopic . '.php', '&'));

        try
        {
            $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['id', 'user_id', 'id_category', 'title', 'subtitle', 'nbr_msg', 'last_msg_id', 'first_msg_id', 'last_timestamp', 'status', 'display_msg'], 'WHERE id=:id', ['id' => $idtopic]);
        }
        catch (RowNotFoundException $e)
        {
            $topic = [];
        }

        if (!empty($topic))
        {
            HooksService::execute_hook_action('forum_unlock_topic', 'forum', array_merge($topic, ['url' => Url::to_rel('/forum/topic' . url('.php?id=' . $idtopic, '-' . $idtopic . '-' . Url::encode_rewrite($topic['title']) . '.php'))]));
        }
    }

    //Moves a topic.
    function Move_topic(int $idtopic, int $id_category, int $id_category_dest): void
    {
        //Fetches the number of messages in the topics table
        try
        {
            $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['id', 'user_id', 'id_category', 'title', 'subtitle', 'nbr_msg', 'last_msg_id', 'first_msg_id', 'last_timestamp', 'status', 'display_msg'], 'WHERE id=:id', ['id' => $idtopic]);
        }
        catch (RowNotFoundException $e)
        {
            $error_controller = PHPBoostErrors::unexisting_element();
            DispatchManager::redirect($error_controller);
        }

        $topic['nbr_msg'] = !empty($topic['nbr_msg']) ? NumberHelper::numeric($topic['nbr_msg']) : 1;

        //Moves the topic to the new category
        PersistenceContext::get_querier()->update(PREFIX . "forum_topics", ['id_category' => $id_category_dest], 'WHERE id = :id', ['id' => $idtopic]);

        //Now updates the last_topic_id in the categories.
        $this->Update_last_topic_id($id_category);

        //Now updates the last_topic_id in the categories.
        $this->Update_last_topic_id($id_category_dest);

        //Inserts the action into the history.
        forum_history_collector(H_MOVE_TOPIC, $topic['user_id'], 'topic' . url('.php?id=' . $idtopic, '-' . $idtopic . '.php', '&'));

        ForumCategoriesCache::invalidate();

        $categories_cache = ForumCategoriesCache::load();
        HooksService::execute_hook_action('forum_move_topic', 'forum', array_merge($topic, ['url' => Url::to_rel('/forum/topic' . url('.php?id=' . $idtopic, '-' . $idtopic . '-' . Url::encode_rewrite($topic['title']) . '.php'))]), StringVars::replace_vars(LangLoader::get_message('forum.specific_hook.forum_move_topic.description', 'common', 'forum'), ['old_category' => $categories_cache->get_category($id_category)->get_name(), 'new_category' => $categories_cache->get_category($id_category_dest)->get_name()]));
    }

    //Splits a topic
    function Cut_topic(int $id_msg_cut, int $idtopic, int $id_category, int $id_category_dest, string $title, string $subtitle, string $content, string $type, int $msg_user_id, int $last_user_id, int $last_msg_id): int
    {
        $now = new Date();
        //Computes the number of moved messages.
        $nbr_msg = PersistenceContext::get_querier()->count(PREFIX . "forum_msg", 'WHERE idtopic = :idtopic AND id >= :id', ['idtopic' => $idtopic, 'id' => $id_msg_cut]);
        $nbr_msg = !empty($nbr_msg) ? NumberHelper::numeric($nbr_msg) : 1;

        //Inserts the new topic.
        $result = PersistenceContext::get_querier()->insert(PREFIX . "forum_topics", ['id_category' => $id_category_dest, 'title' => $title, 'subtitle' => $subtitle, 'user_id' => $msg_user_id, 'nbr_msg' => $nbr_msg, 'nbr_views' => 0, 'last_user_id' => $last_user_id, 'last_msg_id' => $last_msg_id, 'last_timestamp' => $now->get_timestamp(), 'first_msg_id' => $id_msg_cut, 'type' => $type, 'status' => 1, 'aprob' => 0]);
        $last_topic_id = $result->get_last_inserted_id(); //Last inserted topic

        //Updates the message.
        PersistenceContext::get_querier()->update(PREFIX . "forum_msg", ['content' => $content], 'WHERE id = :id', ['id' => $id_msg_cut]);

        //Moves the messages.
        $messages_to_move = [];
        $result = PersistenceContext::get_querier()->select_rows(PREFIX . 'forum_msg', ['id'], 'WHERE idtopic = :idtopic AND id >= :id', ['idtopic' => $idtopic, 'id' => $id_msg_cut]);
        while ($row = $result->fetch())
        {
            $messages_to_move[] = $row['id'];
        }
        $result->dispose();

        if (!empty($messages_to_move))
        {
            PersistenceContext::get_querier()->update(PREFIX . "forum_msg", ['idtopic' => $last_topic_id], 'WHERE id IN :ids_list', ['ids_list' => $messages_to_move]);
        }

        //Updates the old topic
        $previous_topic = [];
        try
        {
            $previous_topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_msg', ['id', 'user_id', 'timestamp'], 'WHERE id<:id AND idtopic =:idtopic ORDER BY timestamp DESC LIMIT 0, 1', ['id' => $id_msg_cut, 'idtopic' => $idtopic]);
        }
        catch (RowNotFoundException $e)
        {
            $error_controller = PHPBoostErrors::unexisting_element();
            DispatchManager::redirect($error_controller);
        }

        PersistenceContext::get_querier()->inject("UPDATE " . PREFIX . "forum_topics SET last_user_id = '" . $previous_topic['user_id'] . "', last_msg_id = '" . $previous_topic['id'] . "', nbr_msg = nbr_msg - " . $nbr_msg . ", last_timestamp = '" . $previous_topic['timestamp'] . "'  WHERE id = '" . $idtopic . "'");

        //Updates the old category, if it is different.
        if ($id_category != $id_category_dest)
        {
            //Now updates the last_topic_id in the categories.
            $this->Update_last_topic_id($id_category_dest);
        }

        //Now updates the last_topic_id in the categories.
        $this->Update_last_topic_id($id_category);

        //Marks as read the message before the split message, which is the last message of the old category, for all the users.
        PersistenceContext::get_querier()->update(PREFIX . "forum_view", ['last_view_id' => $previous_topic['id'], 'timestamp' => time()], 'WHERE idtopic = :idtopic', ['idtopic' => $idtopic]);

        //Inserts the action into the history.
        forum_history_collector(H_CUT_TOPIC, 0, 'topic' . url('.php?id=' . $last_topic_id, '-' . $last_topic_id . '.php', '&'));

        ForumCategoriesCache::invalidate();

        return $last_topic_id;
    }

    //Adds an alert on a topic.
    function Alert_topic(int $alert_post, string $alert_title, string $alert_content): void
    {
        $lang = LangLoader::get_all_langs('forum');
        $topic_infos = [];
        try
        {
            $topic_infos = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ["id_category", "title"], 'WHERE id=:id', ['id' => $alert_post]);
        }
        catch (RowNotFoundException $e)
        {
            $error_controller = PHPBoostErrors::unexisting_element();
            DispatchManager::redirect($error_controller);
        }

        $result = PersistenceContext::get_querier()->insert(PREFIX . "forum_alerts", ['id_category' => $topic_infos['id_category'], 'idtopic' => $alert_post, 'title' => $alert_title, 'content' => $alert_content, 'user_id' => AppContext::get_current_user()->get_id(), 'status' => 0, 'idmodo' => 0, 'timestamp' => time()]);

        $alert_id = $result->get_last_inserted_id();

        $contribution = new Contribution();

        //The id of the file in the module. It's useful when the module wants to search a contribution (we will need it in the file edition)
        $contribution->set_id_in_module($alert_id);
        //The entitled of the contribution
        $contribution->set_entitled(sprintf($lang['forum.non.compliant.topic'], stripslashes($alert_title)));
        //The URL where a validator can treat the contribution (in the file edition panel)
        $contribution->set_fixing_url('/forum/moderation_forum.php?action=alert&id=' . $alert_id);
        //Description
        $contribution->set_description(stripslashes($alert_content));
        //Who is the contributor?
        $contribution->set_poster_id(AppContext::get_current_user()->get_id());
        //The module
        $contribution->set_module('forum');
        //It's an alert, we will be able to manage other kinds of contributions in the module if we choose to use a type.
        $contribution->set_type('alert');

        //Writing authorization assignation
        $contribution->set_auth(
        //We shift the authorization bit to the one with which the contribution class works, namely Contribution::CONTRIBUTION_AUTH_BIT
        //We shift the authorization bit to the one with which the contribution class works, Contribution::CONTRIBUTION_AUTH_BIT
            Authorizations::capture_and_shift_bit_auth(
                CategoriesService::get_categories_manager('forum')->get_heritated_authorizations($topic_infos['id_category'], Category::MODERATION_AUTHORIZATIONS, Authorizations::AUTH_CHILD_PRIORITY),
                Category::MODERATION_AUTHORIZATIONS, Contribution::CONTRIBUTION_AUTH_BIT
            )
        );

        //Sending the contribution to the kernel. It will place it in the contribution panel to be approved
        ContributionService::save_contribution($contribution);
    }

    //Marks an alert on a topic as solved.
    function Solve_alert_topic(int $id_alert): void
    {
        PersistenceContext::get_querier()->update(PREFIX . "forum_alerts", ['status' => 1, 'idmodo' => AppContext::get_current_user()->get_id()], 'WHERE id = :id', ['id' => $id_alert]);

        //Inserts the action into the history.
        forum_history_collector(H_SOLVE_ALERT, 0, 'moderation_forum.php?action=alert&id=' . $id_alert);

        //If the corresponding contribution is not settled, we settle it
        $corresponding_contributions = ContributionService::find_by_criteria('forum', $id_alert, 'alert');
        if (count($corresponding_contributions) > 0)
        {
            foreach ($corresponding_contributions as $contribution)
            {
                $contribution->set_status(Event::EVENT_STATUS_PROCESSED);
                ContributionService::save_contribution($contribution);
            }
        }
    }

    //Marks an alert on a topic as pending.
    function Wait_alert_topic(int $id_alert): void
    {
        PersistenceContext::get_querier()->update(PREFIX . 'forum_alerts', ['status' => 0, 'idmodo' => 0], 'WHERE id=:id', ['id' => $id_alert]);

        //Inserts the action into the history.
        forum_history_collector(H_WAIT_ALERT, 0, 'moderation_forum.php?action=alert&id=' . $id_alert);
    }

    //Deletes an alert on a topic.
    function Del_alert_topic(int $id_alert): void
    {
        PersistenceContext::get_querier()->delete(PREFIX . 'forum_alerts', 'WHERE id=:id', ['id' => $id_alert]);

        //If the corresponding contribution is not settled, we settle it
        $corresponding_contributions = ContributionService::find_by_criteria('forum', $id_alert, 'alert');
        if (count($corresponding_contributions) > 0)
        {
            $file_contribution = $corresponding_contributions[0];

            //We delete the contribution
            ContributionService::delete_contribution($file_contribution);
        }

        //Inserts the action into the history.
        forum_history_collector(H_DEL_ALERT);
    }

    //Adds a poll.
    function Add_poll(int $idtopic, string $question, array $answers, int $nbr_votes, string $type): void
    {
        $topic_title = '';
        try
        {
            $topic_title = PersistenceContext::get_querier()->get_column_value(ForumSetup::$forum_topics_table, 'title', 'WHERE id = :id', ['id' => $idtopic]);
        }
        catch (RowNotFoundException $e) {}

        $properties = ['idtopic' => $idtopic, 'question' => $question, 'answers' => implode('|', $answers), 'voter_id' => 0, 'votes' => trim(str_repeat('0|', $nbr_votes)), 'type' => NumberHelper::numeric($type)];
        PersistenceContext::get_querier()->insert(PREFIX . "forum_poll", $properties);
        HooksService::execute_hook_action('forum_add_poll', 'forum', array_merge($properties, ['id' => $idtopic, 'title' => $question, 'url' => Url::to_rel('/forum/topic' . url('.php?id=' . $idtopic, '-' . $idtopic . ($topic_title ? '-' . Url::encode_rewrite($topic_title) : '') . '.php'))]));
    }

    //Edits a poll.
    function Update_poll(int $idtopic, string $question, array $answers, string $type): void
    {
        //Check => checks whether there are no new answers to add.
        $previous_votes = [];
        try
        {
            $previous_votes = explode('|', PersistenceContext::get_querier()->get_column_value(PREFIX . "forum_poll", 'votes', 'WHERE idtopic = :idtopic', ['idtopic' => $idtopic]));
        }
        catch (RowNotFoundException $e) {}

        $votes = [];
        foreach ($answers as $key => $answer_value) //Retrieves the previous votes.
        {
            $votes[$key] = isset($previous_votes[$key]) ? $previous_votes[$key] : 0;
        }

        $topic_title = '';
        try
        {
            $topic_title = PersistenceContext::get_querier()->get_column_value(ForumSetup::$forum_topics_table, 'title', 'WHERE id = :id', ['id' => $idtopic]);
        }
        catch (RowNotFoundException $e) {}

        $properties = ['question' => $question, 'answers' => implode('|', $answers), 'votes' => implode('|', $votes), 'type' => $type];
        PersistenceContext::get_querier()->update(PREFIX . "forum_poll", $properties, 'WHERE idtopic = :idtopic', ['idtopic' => $idtopic]);
        HooksService::execute_hook_action('forum_edit_poll', 'forum', array_merge($properties, ['idtopic' => $idtopic, 'id' => $idtopic, 'title' => $question, 'url' => Url::to_rel('/forum/topic' . url('.php?id=' . $idtopic, '-' . $idtopic . ($topic_title ? '-' . Url::encode_rewrite($topic_title) : '') . '.php'))]));
    }

    //Deletes a poll.
    function Del_poll(int $idtopic): void
    {
        PersistenceContext::get_querier()->delete(PREFIX . 'forum_poll', 'WHERE idtopic=:id', ['id' => $idtopic]);
    }

    ## Private Method ##
    //Updates each category regardless of the depth level of the source category. Most favorable and common case: only 3 queries.
    function Update_last_topic_id(int $id_category): void
    {
        $category = CategoriesService::get_categories_manager('forum')->get_categories_cache()->get_category($id_category);
        $children = CategoriesService::get_categories_manager('forum')->get_categories_cache()->get_children($id_category);
        $cat_ids = implode(', ', array_keys($children));
        if (empty($cat_ids))
        {
            $cat_ids = $id_category;
        }

        //Retrieves the timestamp of the category's last message.
        $last_timestamp = 0;
        try
        {
            $last_timestamp = PersistenceContext::get_querier()->get_column_value(ForumSetup::$forum_topics_table, 'MAX(last_timestamp)', 'WHERE id_category IN (' . $cat_ids . ')');
        }
        catch (RowNotFoundException $e) {}

        $last_topic_id = 0;
        try
        {
            $last_topic_id = PersistenceContext::get_querier()->get_column_value(ForumSetup::$forum_topics_table, 'MAX(id)', 'WHERE last_timestamp = :timestamp', ['timestamp' => $last_timestamp]);
        }
        catch (RowNotFoundException $e) {}

        PersistenceContext::get_querier()->update(ForumSetup::$forum_cats_table, ['last_topic_id' => (int)$last_topic_id ], 'WHERE id = :id', ['id' => $id_category]);

        if ($category->get_id_parent() != Category::ROOT_CATEGORY) //Recursive call if sub-forum.
        {
            $this->Update_last_topic_id($category->get_id_parent()); //Recursive call.
        }
    }

    //Emulates the PHP 5 array_diff_key function
    function array_diff_key_emulate(): ?array
    {
        $args = func_get_args();
        if (count($args) < 2)
        {
            user_error('Wrong parameter count for array_diff_key()', E_USER_WARNING);
            return null;
        }

        // Check arrays
        $array_count = count($args);
        for ($i = 0; $i !== $array_count; $i++)
        {
            if (!is_array($args[$i]))
            {
                user_error('array_diff_key() Argument #' . ($i + 1) . ' is not an array', E_USER_WARNING);
                return null;
            }
        }

        $result = $args[0];
        foreach ($args[0] as $key1 => $value1)
        {
            for ($i = 1; $i !== $array_count; $i++)
            {
                foreach ($args[$i] as $key2 => $value2)
                {
                    if ((string) $key1 === (string) $key2)
                    {
                        unset($result[$key2]);
                        break 2;
                    }
                }
            }
        }
        return $result;
    }

    public static function mention_user(array $matches): string
    {
        try
        {
            $req = PersistenceContext::get_querier()->select_single_row(PREFIX . 'member', ['user_id', 'display_name'], 'WHERE display_name = :name', ['name' => $matches[1]]);
            return '<a href="'.UserUrlBuilder::profile($req['user_id'])->rel().'" class="offload">@' . $matches[1] . '</a>';
        }
        catch(RowNotFoundException $e)
        {
            return $matches[0];
        }
    }
}
?>