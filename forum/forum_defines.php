<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Regis VIARRE <crowkait@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 2.0 - 2008 03 26
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @author      Loic ROUCHON <horn@phpboost.com>
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
*/

if (defined('PHPBOOST') !== true)
{
	exit;
}

//Historique.
define('H_DELETE_MSG', 'delete_msg'); // Delete a message.
define('H_DELETE_TOPIC', 'delete_topic'); // Delete a topic.
define('H_LOCK_TOPIC', 'lock_topic'); // Lock a topic.
define('H_UNLOCK_TOPIC', 'unlock_topic'); // Unlock a topic.
define('H_MOVE_TOPIC', 'move_topic'); // Move a topic.
define('H_CUT_TOPIC', 'cut_topic'); // Split a topic.
define('H_SET_WARNING_USER', 'set_warning_user'); // Update the warning percentage.
define('H_BAN_USER', 'ban_user'); // Update the warning percentage.
define('H_EDIT_MSG', 'edit_msg'); // Edit a member's message.
define('H_EDIT_TOPIC', 'edit_topic'); // Edit a member's topic.
define('H_SOLVE_ALERT', 'solve_alert'); // Resolve an alert.
define('H_WAIT_ALERT', 'wait_alert'); // Put an alert on hold.
define('H_DEL_ALERT', 'del_alert'); // Delete an alert.
define('H_READONLY_USER', 'readonly_user'); // Set a member to read-only.

?>
