<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Regis VIARRE <crowkait@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 1.2 - 2005 08 14
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

/** @var ForumConfig $config */
define('PATH_TO_ROOT', is_dir(__DIR__ . '/../../modules') ? '../..' : '..');

require_once(PATH_TO_ROOT . '/kernel/begin.php');
require_once(ModulesManager::get_module_path('forum') . '/forum_begin.php');

$Bread_crumb->add($config->get_forum_name(), 'index.php');
require_once(PATH_TO_ROOT . '/kernel/header_no_display.php');

$request = AppContext::get_request();

// GET variables.
$idt_get  = $request->get_getint('id', 0);
$idm_get  = $request->get_getint('idm', 0);
$del      = $request->get_getbool('del', false);
$alert    = $request->get_getvalue('a', '');
$read     = $request->get_getbool('read', false);
$msg_d    = $request->get_getbool('msg_d', false);
$lock_get = $request->get_getvalue('lock', '');
$page_get = $request->get_getint('p', 1);
$selected = $request->get_getstring('selected', '');

$track        = $request->get_getvalue('t', '');
$untrack      = $request->get_getvalue('ut', '');
$track_pm     = $request->get_getvalue('tp', '');
$untrack_pm   = $request->get_getvalue('utp', '');
$track_mail   = $request->get_getvalue('tm', '');
$untrack_mail = $request->get_getvalue('utm', '');

$poll = $request->get_postbool('valid_forum_poll', false); // Forum poll.
$massive_action_type = $request->get_postvalue('massive_action_type', ''); // Bulk operation.

$Forumfct = new Forum();

$id_topic = $msg = $topic = $info_poll = $message_selected = [];

if (!empty($idm_get) && $del) // Delete a message or topic.
{
    AppContext::get_session()->csrf_get_protect(); // CSRF protection.

	// Get message information.
    try
    {
        $msg = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_msg', ['user_id', 'idtopic'], 'WHERE id=:id', ['id' => $idm_get]);
    }
    catch (RowNotFoundException $e)
    {
        $error_controller = PHPBoostErrors::unexisting_element();
        DispatchManager::redirect($error_controller);
    }

	// Get the topic information.
    try
    {
        $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['user_id', 'id_category', 'title', 'subtitle', 'first_msg_id', 'last_msg_id', 'last_timestamp'], 'WHERE id=:id', ['id' => $msg['idtopic']]);
    }
    catch (RowNotFoundException $e)
    {
        $error_controller = PHPBoostErrors::unexisting_element();
        DispatchManager::redirect($error_controller);
    }

	// Deleting the first message deletes the entire topic (admins and moderators only).
    if (!empty($msg['idtopic']) && $topic['first_msg_id'] == $idm_get)
    {
        if (!empty($msg['idtopic']) && (ForumAuthorizationsService::check_authorizations($topic['id_category'])->moderation() || AppContext::get_current_user()->get_id() == $topic['user_id']))
        {
            $Forumfct->Del_topic($msg['idtopic']); // Delete the topic.
        }
        else
        {
            $error_controller = PHPBoostErrors::unexisting_page();
            DispatchManager::redirect($error_controller);
        }

        AppContext::get_response()->redirect('/forum/forum' . url('.php?id=' . $topic['id_category'], '-' . $topic['id_category'] . '.php', '&'));
    }
    elseif (!empty($msg['idtopic']) && $topic['first_msg_id'] != $idm_get) // Delete a message.
    {
        if (!empty($topic['id_category']) && (ForumAuthorizationsService::check_authorizations($topic['id_category'])->moderation() || AppContext::get_current_user()->get_id() == $msg['user_id']))
        {
            list($nbr_msg, $previous_msg_id) = $Forumfct->Del_msg($idm_get, $msg['idtopic'], $topic['id_category'], $topic['first_msg_id'], $topic['last_msg_id'], $topic['last_timestamp'], $msg['user_id']);
        }
        else
        {
            $error_controller = PHPBoostErrors::unexisting_page();
            DispatchManager::redirect($error_controller);
        }

        if ($nbr_msg === false && $previous_msg_id === false) // Deletion failed.
        {
            $error_controller = PHPBoostErrors::unexisting_page();
            DispatchManager::redirect($error_controller);
        }

		// Count the topic's messages before the deleted message ID.
        $last_page = ceil($nbr_msg / $config->get_number_messages_per_page());
        $last_page_rewrite = ($last_page > 1) ? '-' . $last_page : '';
        $last_page = ($last_page > 1) ? '&pt=' . $last_page : '';

        AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $msg['idtopic'] . $last_page, '-' . $msg['idtopic'] . $last_page_rewrite . '.php', '&') . '#m' . $previous_msg_id);
    }
    else
    {
        $error_controller = PHPBoostErrors::unexisting_page();
        DispatchManager::redirect($error_controller);
    }
}
elseif (!empty($idt_get))
{
    AppContext::get_session()->csrf_get_protect(); // CSRF protection.

	// Get the topic information.
    try
    {
        $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['user_id', 'id_category', 'title', 'subtitle', 'nbr_msg', 'last_msg_id', 'first_msg_id', 'last_timestamp', 'status', 'display_msg'], 'WHERE id=:id', ['id' => $idt_get]);
    }
    catch (RowNotFoundException $e)
    {
        $error_controller = PHPBoostErrors::unexisting_element();
        DispatchManager::redirect($error_controller);
    }

    if (!ForumAuthorizationsService::check_authorizations($topic['id_category'])->read())
    {
        $error_controller = PHPBoostErrors::unexisting_page();
        DispatchManager::redirect($error_controller);
    }

    try
    {
        $category = CategoriesService::get_categories_manager('forum')->get_categories_cache()->get_category($topic['id_category']);
    }
    catch (CategoryNotFoundException $e)
    {
        $error_controller = PHPBoostErrors::unexisting_page();
        DispatchManager::redirect($error_controller);
    }

	// Encode the URL for potential rewriting; this operation can be resource-intensive.
    $rewrited_cat_title = ServerEnvironmentConfig::load()->is_url_rewriting_enabled() ? '-' . $category->get_rewrited_name() : '';
    // Encode the URL for potential rewriting; this operation can be resource-intensive.
	$rewrited_title = ServerEnvironmentConfig::load()->is_url_rewriting_enabled() ? '-' . Url::encode_rewrite($topic['title']) : '';

	// Change the topic's status (display_msg).
    if ($msg_d)
    {
		// Check whether the topic belongs to the member or whether they are a moderator.
        $check_mbr = 0;
        try
        {
            $check_mbr = PersistenceContext::get_querier()->get_column_value(PREFIX . 'forum_topics', 'user_id', 'WHERE id=:id', ['id' => $idt_get]);
        }
        catch (RowNotFoundException $e) {}

        if ((!empty($check_mbr) && AppContext::get_current_user()->get_id() == $check_mbr) || ForumAuthorizationsService::check_authorizations($topic['id_category'])->moderation())
        {
            PersistenceContext::get_querier()->update(PREFIX . 'forum_topics', ['display_msg' => 1 - $topic['display_msg']], 'WHERE id = :id', ['id' => $idt_get]);

            AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $idt_get, '-' . $idt_get . $rewrited_title . '.php', '&'));
        }
        else
        {
            $error_controller = PHPBoostErrors::unexisting_page();
            DispatchManager::redirect($error_controller);
        }
    }
    elseif ($poll && AppContext::get_current_user()->get_id() !== -1) // Record the poll vote.
    {
        try
        {
            $info_poll = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_poll', ['*'], 'WHERE idtopic=:id', ['id' => $idt_get]);
        }
        catch (RowNotFoundException $e)
        {
            $error_controller = PHPBoostErrors::unexisting_element();
            DispatchManager::redirect($error_controller);
        }

		// Count the vote if the user has not already voted.
        $voter_id = explode('|', $info_poll['voter_id']);
        if (!in_array(AppContext::get_current_user()->get_id(), $voter_id))
        {
			// Append to the existing votes.
            $voter_id[] = AppContext::get_current_user()->get_id();
            $array_votes = explode('|', $info_poll['votes']);

            if ($info_poll['type'] == 0) // Single answer.
            {
                $id_answer = $request->get_postint('forumpoll', 0);
                if (isset($array_votes[$id_answer]))
                {
                    $array_votes[$id_answer]++;
                }
            }
            else // Multiple answers.
            {
				// Check all poll answers in a loop.
                $nbr_answer = count($array_votes);
                for ($i = 0; $i < $nbr_answer; $i++)
                {
                    if ($request->get_postvalue('forumpoll' . $i, false))
                    {
                        $array_votes[$i]++;
                    }
                }
            }

            $properties = ['voter_id' => implode('|', $voter_id), 'votes' => implode('|', $array_votes)];
            PersistenceContext::get_querier()->update(PREFIX . 'forum_poll', $properties, 'WHERE idtopic=:id', ['id' => $idt_get]);
            HooksService::execute_hook_action('forum_answer_poll', 'forum', array_merge($info_poll, $properties, ['id' => $idt_get, 'url' => Url::to_rel('/forum/topic' . url('.php?id=' . $idt_get . '&pt=' . $page_get, '-' . $idt_get . '-' . $page_get . $rewrited_title . '.php'))]));
        }

        AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $idt_get . '&pt=' . $page_get, '-' . $idt_get . '-' . $page_get . $rewrited_title . '.php', '&'));
    }
    elseif (!empty($lock_get))
    {
		// Check whether the user can move or lock the topic.
        if (ForumAuthorizationsService::check_authorizations($topic['id_category'])->moderation())
        {
            if ($lock_get === 'true') // Lock the topic.
            {
                $Forumfct->Lock_topic($idt_get);
                AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $idt_get, '-' . $idt_get . $rewrited_title . '.php', '&'));
            }
            elseif ($lock_get === 'false')  // Unlock the topic.
            {
                $Forumfct->Unlock_topic($idt_get);
                AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $idt_get, '-' . $idt_get . $rewrited_title . '.php', '&'));
            }
        }
        else
        {
            $error_controller = PHPBoostErrors::unexisting_page();
            DispatchManager::redirect($error_controller);
        }
    }
    else
    {
        $error_controller = PHPBoostErrors::unexisting_page();
        DispatchManager::redirect($error_controller);
    }
}
elseif (!empty($track) && AppContext::get_current_user()->check_level(User::MEMBER_LEVEL))
{
    AppContext::get_session()->csrf_get_protect();
    $Forumfct->Track_topic($track); // Add the topic to the followed topics.
    AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $track, '-' . $track . '.php', '&') . '#go-bottom');
}
elseif (!empty($untrack) && AppContext::get_current_user()->check_level(User::MEMBER_LEVEL)) // Remove the topic from the followed topics.
{
    AppContext::get_session()->csrf_get_protect();
    $tracking_type = (int)$request->get_getvalue('trt', 0);
    $Forumfct->Untrack_topic($untrack, $tracking_type); // Remove the topic from the followed topics.
    AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $untrack, '-' . $untrack . '.php', '&') . '#go-bottom');
}
elseif (!empty($track_pm) && AppContext::get_current_user()->check_level(User::MEMBER_LEVEL))
{
    AppContext::get_session()->csrf_get_protect();
    $Forumfct->Track_topic($track_pm, FORUM_PM_TRACKING); // Add the topic to the followed topics.
    AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $track_pm, '-' . $track_pm . '.php', '&') . '#go-bottom');
}
elseif (!empty($untrack_pm) && AppContext::get_current_user()->check_level(User::MEMBER_LEVEL))
{
    AppContext::get_session()->csrf_get_protect();
    $Forumfct->Untrack_topic($untrack_pm, FORUM_PM_TRACKING); // Remove the topic from the followed topics.
    AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $untrack_pm, '-' . $untrack_pm . '.php', '&') . '#go-bottom');
}
elseif (!empty($track_mail) && AppContext::get_current_user()->check_level(User::MEMBER_LEVEL))
{
    AppContext::get_session()->csrf_get_protect();
    $Forumfct->Track_topic($track_mail, FORUM_EMAIL_TRACKING); // Add the topic to the followed topics.
    AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $track_mail, '-' . $track_mail . '.php', '&') . '#go-bottom');
}
elseif (!empty($untrack_mail) && AppContext::get_current_user()->check_level(User::MEMBER_LEVEL))
{
    AppContext::get_session()->csrf_get_protect();
    $Forumfct->Untrack_topic($untrack_mail, FORUM_EMAIL_TRACKING); // Remove the topic from the followed topics.
    AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $untrack_mail, '-' . $untrack_mail . '.php', '&') . '#go-bottom');
}
// -------------------------------------------------------------
// 4. Mark topics as read.
// -------------------------------------------------------------
elseif ($read) // Mark as read.
{
    AppContext::get_session()->csrf_get_protect();

    if (!AppContext::get_current_user()->check_level(User::MEMBER_LEVEL))
    {
        AppContext::get_response()->redirect(UserUrlBuilder::connect());
    }

    $check_last_view_forum = PersistenceContext::get_querier()->count(DB_TABLE_MEMBER_EXTENDED_FIELDS, 'WHERE user_id=:user_id', ['user_id' => AppContext::get_current_user()->get_id()]);

    if (!empty($check_last_view_forum))
    {
        PersistenceContext::get_querier()->update(DB_TABLE_MEMBER_EXTENDED_FIELDS, ['last_view_forum' => time()], 'WHERE user_id=:id', ['id' => AppContext::get_current_user()->get_id()]);
    }
    else
    {
        PersistenceContext::get_querier()->insert(DB_TABLE_MEMBER_EXTENDED_FIELDS, ['user_id' => AppContext::get_current_user()->get_id(), 'last_view_forum' => time()]);
    }

    AppContext::get_session()->recheck_cached_data();

    AppContext::get_response()->redirect('/forum/index.php');
}
elseif (!empty($selected) && !empty($idm_get)) // Select the best answer.
{
    AppContext::get_session()->csrf_get_protect();

    if (!AppContext::get_current_user()->check_level(User::MEMBER_LEVEL)) // Members only.
    {
        AppContext::get_response()->redirect(UserUrlBuilder::connect());
    }

    try
    {
        $message_selected = PersistenceContext::get_querier()->select_single_row(ForumSetup::$forum_message_table, ['*'], 'WHERE id=:id', [
            'id' => $idm_get
        ]);
    }
    catch (RowNotFoundException $e)
    {
        $error_controller = PHPBoostErrors::unexisting_element();
        DispatchManager::redirect($error_controller);
    }

    try
    {
        $topic = PersistenceContext::get_querier()->select_single_row(PREFIX . 'forum_topics', ['user_id'], 'WHERE id=:id', ['id' => $message_selected['idtopic']]);
    }
    catch (RowNotFoundException $e)
    {
        $error_controller = PHPBoostErrors::unexisting_element();
        DispatchManager::redirect($error_controller);
    }

	// Set/unset best answer
    if ($topic['user_id'] == AppContext::get_current_user()->get_id() || AppContext::get_current_user()->check_level(User::MODERATOR_LEVEL))
    {
        if ($selected === "true")
        {
            PersistenceContext::get_querier()->update(ForumSetup::$forum_message_table, ['selected' => 1], 'WHERE id=:id', ['id' => $idm_get]);
            AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $message_selected['idtopic'], '-' . $message_selected['idtopic'] . '.php', '&'));
        }
        elseif ($selected === "false")
        {
            PersistenceContext::get_querier()->update(ForumSetup::$forum_message_table, ['selected' => 0], 'WHERE id=:id', ['id' => $idm_get]);
            AppContext::get_response()->redirect('/forum/topic' . url('.php?id=' . $message_selected['idtopic'], '-' . $message_selected['idtopic'] . '.php', '&'));
        }
        else
        {
            $error_controller = PHPBoostErrors::unexisting_element();
            DispatchManager::redirect($error_controller);
        }
    }
    else
    {
        $error_controller = PHPBoostErrors::user_not_authorized();
        DispatchManager::redirect($error_controller);
    }
}
else
{
    AppContext::get_response()->redirect('/forum/index.php');
}

require_once(PATH_TO_ROOT . '/kernel/footer_no_display.php');
?>