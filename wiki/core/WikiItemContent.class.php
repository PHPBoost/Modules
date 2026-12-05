<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 05
 * @since       PHPBoost 6.0 - 2022 11 18
 */

class WikiItemContent
{
    private int $content_id = 0;
    private int $item_id = 0;
    private string $summary = '';
    private string $content = '';
    private bool $active_content;
    private Url|string $thumbnail_url;
    private string $change_reason = '';
    private int $content_level;
    private string $custom_level = '';
    private array $sources;

    private Date $update_date;

    private User $author_user;
    private string $author_custom_name = '';
    private bool $author_custom_name_enabled;

    const THUMBNAIL_URL = '/templates/__default__/images/default_item.webp';

    const ASC  = 'ASC';
    const DESC = 'DESC';

    const NO_LEVEL = 0;
    const WIP_LEVEL = 1;
    const SKETCH_LEVEL = 2;
    const REDO_LEVEL = 3;
    const CLAIM_LEVEL = 4;
    const TRUST_LEVEL = 5;
    const CUSTOM_LEVEL = 6;

    public function get_content_id(): int
    {
        return $this->content_id;
    }

    public function set_content_id(int $content_id): void
    {
        $this->content_id = $content_id;
    }

    public function get_item_id(): int
    {
        return $this->item_id;
    }

    public function set_item_id(int $item_id): void
    {
        $this->item_id = $item_id;
    }

    public function get_summary(): string
    {
        return $this->summary;
    }

    public function set_summary(string $summary): void
    {
        $this->summary = $summary;
    }

    public function is_summary_enabled(): bool
    {
        return !empty($this->summary);
    }

    public function get_real_summary(): string
    {
        if ($this->is_summary_enabled()) {
            return FormatingHelper::second_parse($this->summary);
        }
        return TextHelper::cut_string(@strip_tags(FormatingHelper::second_parse($this->content), '<br><br/>'), (int)WikiConfig::load()->get_auto_cut_characters_number());
    }

    public function get_content(): string
    {
        return $this->content;
    }

    public function set_content(string $content): void
    {
        $this->content = $content;
    }

    public function get_active_content(): bool
    {
        return $this->active_content;
    }

    public function set_active_content(bool $active_content): void
    {
        $this->active_content = $active_content;
    }

    public function get_thumbnail(): Url|string
    {
        if (!$this->thumbnail_url instanceof Url)
        {
            return new Url($this->thumbnail_url == FormFieldThumbnail::DEFAULT_VALUE ? FormFieldThumbnail::get_default_thumbnail_url(self::THUMBNAIL_URL) : $this->thumbnail_url);
        }

        return $this->thumbnail_url;
    }

    public function set_thumbnail(Url|string $thumbnail): void
    {
        $this->thumbnail_url = $thumbnail;
    }

    public function has_thumbnail(): bool
    {
        $thumbnail = ($this->thumbnail_url instanceof Url) ? $this->thumbnail_url->rel() : $this->thumbnail_url;
        return !empty($thumbnail);
    }

    public function get_change_reason(): string
    {
        return $this->change_reason;
    }

    public function set_change_reason(string $change_reason): void
    {
        $this->change_reason = $change_reason;
    }

    public function get_update_date(): Date
    {
        return $this->update_date;
    }

    public function set_update_date(Date $update_date): void
    {
        $this->update_date = $update_date;
    }

    public function get_author_user(): User
    {
        return $this->author_user;
    }

    public function set_author_user(User $author_user): void
    {
        $this->author_user = $author_user;
    }

    public function get_author_custom_name(): string
    {
        return $this->author_custom_name;
    }

    public function set_author_custom_name(string $author_custom_name): void
    {
        $this->author_custom_name = $author_custom_name;
    }

    public function is_author_custom_name_enabled(): bool
    {
        return $this->author_custom_name_enabled;
    }

    public function get_content_level(): ?int
    {
        return $this->content_level;
    }

    public function set_content_level(int $content_level): void
    {
        $this->content_level = $content_level;
    }

    public function has_content_level(): bool
    {
        return $this->content_level != self::NO_LEVEL;
    }

    public function get_custom_level(): string
    {
        return $this->custom_level;
    }

    public function set_custom_level(string $custom_level): void
    {
        $this->custom_level = $custom_level;
    }

    public function add_source(array $source): void
    {
        $this->sources[] = $source;
    }

    public function set_sources(array $sources): void
    {
        $this->sources = $sources;
    }

    public function get_sources(): array
    {
        return $this->sources;
    }

    public function get_properties(): array
    {
        return [
            'content_id'            => $this->get_content_id(),
            'item_id'               => $this->get_item_id(),
            'summary'               => $this->get_summary(),
            'content'               => $this->get_content(),
            'active_content'        => $this->get_active_content(),
            'change_reason'         => $this->get_change_reason(),
            'update_date'           => $this->get_update_date()->get_timestamp(),
            'author_user_id'        => $this->get_author_user()->get_id(),
            'author_custom_name'    => $this->get_author_custom_name(),
            'thumbnail'             => $this->get_thumbnail()->relative(),
            'content_level'         => $this->get_content_level(),
            'custom_level'          => $this->get_custom_level(),
            'sources'               => TextHelper::serialize($this->get_sources())
        ];
    }

    public function set_properties(array $properties): void
    {
        $this->content_id       = $properties['content_id'];
        $this->item_id          = $properties['item_id'];
        $this->summary          = $properties['summary'] ?? '';
        $this->content          = $properties['content'];
        $this->active_content   = $properties['active_content'];
        $this->change_reason    = $properties['change_reason'];
        $this->update_date      = new Date($properties['update_date'], Timezone::SERVER_TIMEZONE);
        $this->thumbnail_url    = $properties['thumbnail'];
        $this->content_level    = $properties['content_level'];
        $this->custom_level     = $properties['custom_level'] ?? '';
        $this->sources          = !empty($properties['sources']) ? TextHelper::unserialize($properties['sources']) : [];

        $user = new User();
        if (!empty($properties['user_id']))
        {
            $user->set_properties($properties);
        }
        else
        {
            $user->init_visitor_user();
        }

        $this->set_author_user($user);

        $this->author_custom_name           = !empty($properties['author_custom_name']) ? $properties['author_custom_name'] : '';
        $this->author_custom_name_enabled   = !empty($properties['author_custom_name']);
    }

    public function init_default_properties(): void
    {
        $this->content                      = WikiConfig::load()->get_default_content();
        $this->active_content               = true;
        $this->thumbnail_url                = '';
        $this->update_date                  = new Date();
        $this->author_custom_name           = AppContext::get_current_user()->get_display_name();
        $this->author_custom_name_enabled   = false;
        $this->content_level                = self::NO_LEVEL;
        $this->sources                      = [];
        $this->author_user                  = AppContext::get_current_user();
    }
}
?>
