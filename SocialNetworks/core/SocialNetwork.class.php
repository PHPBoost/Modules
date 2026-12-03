<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 5.1 - 2018 04 10
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

interface SocialNetwork
{
	/**
	 * @return string Name of the social network
	 */
	function get_name(): string;

	/**
	 * @return string Icon of the social network (usually its id)
	 */
	function get_icon_name(): string;

	/**
	 * @return string CSS class name of the social network (usually its id)
	 */
	function get_css_class(): string;

	/**
	 * @return bool true if the social network has a content sharing url
	 */
	function has_content_sharing_url(): bool;

	/**
	 * @return string Content sharing url
	 */
	function get_content_sharing_url(): string;

	/**
	 * @return bool true if the social network has a content sharing url for mobile devices
	 */
	function has_mobile_content_sharing_url(): bool;

	/**
	 * @return string Content sharing url for mobile devices
	 */
	function get_mobile_content_sharing_url(): string;

	/**
	 * @return bool true if the social network must only be displayed on mobile devices
	 */
	function is_mobile_only(): bool;

	/**
	 * @return bool true if the social network must only be displayed on desktop devices
	 */
	function is_desktop_only(): bool;

	/**
	 * @return string contains HTML share tag image rendering
	 */
	function get_share_image_renderer_html(): string;

	/**
	 * @return bool true if the social network has an authentication method
	 */
	function has_authentication(): bool;

	/**
	 * @return ExternalAuthentication class
	 */
	function get_external_authentication(): mixed;

	/**
	 * @return bool true if the social network needs identifiers (API keys) to be configured
	 */
	function authentication_identifiers_needed(): bool;

	/**
	 * @return bool true if the social network needs API secret with the API Key / ID to be configured
	 */
	function authentication_client_secret_needed(): bool;

	/**
	 * @return string Identifiers creation url
	 */
	function get_identifiers_creation_url(): string;

	/**
	 * @return bool true if the social network needs a callback url in its configuration
	 */
	function callback_url_needed(): bool;
}
?>
