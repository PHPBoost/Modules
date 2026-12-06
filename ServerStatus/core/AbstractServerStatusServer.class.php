<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 06
 * @since       PHPBoost 4.0 - 2013 08 09
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

abstract class AbstractServerStatusServer
{
	const DISPLAY_SERVER_AUTHORIZATIONS = 1;

	const ONLINE  = true;
	const OFFLINE = false;

	const DNS = 'dns';
	const IP  = 'ip';

	const TCP = 'tcp';
	const UDP = 'udp';

	protected string $name;
	protected string $rewrited_name;
	protected string $description = '';
	protected string $address_type = self::IP;
	protected string $address = '';
	protected int|string $port;
	protected bool $status = self::OFFLINE;
	protected bool $displayed = true;
	protected array $authorizations = ['r-1' => 1, 'r0' => 1, 'r1' => 1];
	protected int $last_check_time = 0;

	protected string $id;
	protected string $protocol = self::TCP;
	protected int $default_port = 0;

	protected mixed $Socket = null;

	public function __construct(string $name, int $default_port)
	{
		$this->set_name($name);
		$this->set_rewrited_name($name);
		$this->set_id($this->rewrited_name);
		$this->set_default_port($default_port);
	}

	public function set_name(string $name): void
	{
		$this->name = $name;
	}

	public function get_name(): string
	{
		return $this->name;
	}

	public function set_rewrited_name(string $name): void
	{
		$this->rewrited_name = Url::encode_rewrite($name);
	}

	public function get_rewrited_name(): string
	{
		return $this->rewrited_name;
	}

	public function set_description(string $description): void
	{
		$this->description = $description;
	}

	public function get_description(): string
	{
		return $this->description;
	}

	public function set_address_type(string $value): void
	{
		$this->address_type = $value;
	}

	public function get_address_type(): string
	{
		return $this->address_type;
	}

	public function address_type_is_dns(): string
	{
		return $this->address_type == self::DNS;
	}

	public function address_type_is_ip(): string
	{
		return $this->address_type == self::IP;
	}

	public function set_address(string $value): void
	{
		$this->address = $value;
	}

	public function get_address(): string
	{
		return $this->address;
	}

	public function set_port(int $value): void
	{
		$this->port = $value;
	}

	public function get_port(): int
	{
		return (int)$this->port;
	}

	public function online(): void
	{
		$this->status = self::ONLINE;
	}

	public function offline(): void
	{
		$this->status = self::OFFLINE;
	}

	public function is_online(): bool
	{
		return $this->status;
	}

	public function displayed(): void
	{
		$this->displayed = true;
	}

	public function not_displayed(): void
	{
		$this->displayed = false;
	}

	public function is_displayed(): bool
	{
		return $this->displayed;
	}

	public function get_authorizations(): array
	{
		return $this->authorizations;
	}

	public function set_authorizations(array $array): void
	{
		$this->authorizations = $array;
	}

	public function is_authorized(): bool
	{
		return AppContext::get_current_user()->check_auth($this->authorizations, self::DISPLAY_SERVER_AUTHORIZATIONS);
	}

	public function get_last_check_time(): int
	{
		return $this->last_check_time;
	}

	public function set_last_check_time(int $value): void
	{
		$this->last_check_time = $value;
	}

	public function get_type(): string
	{
		return get_class($this);
	}

	public function get_id(): string
	{
		return $this->id;
	}

	public function set_id(string $value): void
	{
		$this->id = $value;
	}

	public function get_protocol(): string
	{
		return $this->protocol == 'udp' ? 'udp' : 'tcp';
	}

	protected function protocol_tcp(): void
	{
		$this->protocol = self::TCP;
	}

	protected function protocol_udp(): void
	{
		$this->protocol = self::UDP;
	}

	public function get_default_port(): int
	{
		return $this->default_port;
	}

	protected function set_default_port(int $value): void
	{
		$this->default_port = $value;
	}

	public function get_medium_icon(): string
	{
		return Url::to_rel('/modules/ServerStatus/templates/images/icons/32/' . $this->id . '.png');
	}

	public function has_medium_icon(): bool
	{
		$file = new File(PATH_TO_ROOT . '/modules/ServerStatus/templates/images/icons/32/' . $this->id . '.png');
		return $file->exists();
	}

	public function get_large_icon(): string
	{
		return Url::to_rel('/modules/ServerStatus/templates/images/icons/64/' . $this->id . '.png');
	}

	public function has_large_icon(): bool
	{
		$file = new File(PATH_TO_ROOT . '/modules/ServerStatus/templates/images/icons/64/' . $this->id . '.png');
		return $file->exists();
	}

	public function check_status(bool $force_check = false): void
	{
		$config = ServerStatusConfig::load();
		$timeout = $config->get_timeout() / 1000;

		if ((($this->get_last_check_time() + ($config->get_refresh_delay() * 60)) < time()) || $force_check)
		{
			$this->Socket = @fsockopen($this->get_protocol() . '://' . $this->get_address(), (int)$this->get_port(), $ErrNo, $ErrStr, $timeout);

			if (is_resource($this->Socket))
            {
				@stream_set_timeout($this->Socket, intval($timeout));
				$this->online();
            }
			else
            {
				$this->offline();
            }

			$this->check_parameters();

			if (is_resource($this->Socket))
			{
				@fclose($this->Socket);
			}
			$this->Socket = null;

			$this->set_last_check_time(time());
		}
	}

	public function check_parameters(): bool
    {
        return false;
    }

	public function get_view(): string
	{
		$lang = LangLoader::get_all_langs('ServerStatus');
		$config = ServerStatusConfig::load();

		$tpl = new FileTemplate('ServerStatus/ServerStatusServer.tpl');
		$tpl->add_lang($lang);

		$tpl->put_all([
			'C_ICON' => $this->has_large_icon(),
			'C_ADDRESS_DISPLAYED' => $config->is_address_displayed(),
			'C_ONLINE' => $this->is_online(),
			'C_DESCRIPTION' => !empty($this->description),
			'ANCHOR' => $this->rewrited_name,
			'ICON' => $this->get_large_icon(),
			'NAME' => $this->name,
			'DESCRIPTION' => FormatingHelper::second_parse($this->description),
			'ADDRESS' => $this->address,
			'PORT' => $this->port
		]);

		return $tpl->render();
	}
}
?>
