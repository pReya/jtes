<?php

namespace Jtes;

/**
 * Built-in icons for the social profiles in the header:
 * a white glyph on a dark rounded square, drawn on a 24 × 24 grid.
 *
 * The backed value is what gets stored as `platform` or `icon`
 * in the site's `social` structure. The Panel icons in
 * site/plugins/jtes/index.js are generated from this enum
 * (php site/plugins/jtes/bin/panel-icons.php).
 */
enum SocialIcon: string
{
	case Facebook   = 'facebook';
	case Instagram  = 'instagram';
	case SoundCloud = 'soundcloud';
	case Spotify    = 'spotify';
	case Podcasts   = 'podcasts';
	case YouTube    = 'youtube';
	case Mixcloud   = 'mixcloud';
	case Hearthis   = 'hearthis';
	case Bandcamp   = 'bandcamp';
	case Twitch     = 'twitch';
	case TikTok     = 'tiktok';
	case X          = 'x';
	case Mastodon   = 'mastodon';
	case Bluesky    = 'bluesky';
	case Telegram   = 'telegram';
	case Website    = 'website';
	case Mail       = 'mail';
	case Rss        = 'rss';

	/**
	 * The dark rounded square behind every glyph
	 */
	public const BACKGROUND = '<rect width="24" height="24" rx="3" fill="#222"/>';

	/**
	 * Glyph for unknown platforms
	 */
	public const FALLBACK = '<circle cx="12" cy="12" r="3" fill="#fff"/>';

	public function label(): string
	{
		return match ($this) {
			self::Facebook   => 'Facebook',
			self::Instagram  => 'Instagram',
			self::SoundCloud => 'SoundCloud',
			self::Spotify    => 'Spotify',
			self::Podcasts   => 'Apple Podcasts',
			self::YouTube    => 'YouTube',
			self::Mixcloud   => 'Mixcloud',
			self::Hearthis   => 'hearthis.at',
			self::Bandcamp   => 'Bandcamp',
			self::Twitch     => 'Twitch',
			self::TikTok     => 'TikTok',
			self::X          => 'X',
			self::Mastodon   => 'Mastodon',
			self::Bluesky    => 'Bluesky',
			self::Telegram   => 'Telegram',
			self::Website    => 'Website',
			self::Mail       => 'E-Mail',
			self::Rss        => 'RSS-Feed',
		};
	}

	/**
	 * White glyph markup, drawn for the dark background
	 */
	public function glyph(): string
	{
		return match ($this) {
			self::Facebook   => '<path fill="#fff" d="M13.2 19v-6.1h2.1l.3-2.5h-2.4V8.9c0-.7.2-1.2 1.2-1.2h1.3V5.5c-.2 0-1-.1-1.9-.1-1.9 0-3.1 1.1-3.1 3.2v1.8H8.6v2.5h2.1V19z"/>',
			self::Instagram  => '<rect x="5.5" y="5.5" width="13" height="13" rx="3.6" fill="none" stroke="#fff" stroke-width="1.6"/><circle cx="12" cy="12" r="3" fill="none" stroke="#fff" stroke-width="1.6"/><circle cx="15.7" cy="8.3" r="1" fill="#fff"/>',
			self::SoundCloud => '<g fill="#fff"><rect x="3.6" y="12.2" width="1.1" height="3.8" rx=".5"/><rect x="5.6" y="10.8" width="1.1" height="5.2" rx=".5"/><rect x="7.6" y="9.6" width="1.1" height="6.4" rx=".5"/><path d="M9.6 16V9.3c.7-.5 1.6-.8 2.6-.8 2.2 0 4 1.6 4.3 3.7.3-.1.6-.2 1-.2 1.4 0 2.5 1.1 2.5 2s-1.1 2-2.5 2z"/></g>',
			self::Spotify    => '<circle cx="12" cy="12" r="7.2" fill="#fff"/><g fill="none" stroke="#222" stroke-linecap="round"><path d="M8 10c2.7-.8 5.7-.6 8.2.8" stroke-width="1.5"/><path d="M8.5 12.6c2.2-.6 4.5-.4 6.6.7" stroke-width="1.3"/><path d="M9 15c1.7-.4 3.4-.3 4.9.5" stroke-width="1.1"/></g>',
			self::Podcasts   => '<g fill="none" stroke="#fff" stroke-width="1.4" stroke-linecap="round"><path d="M8.1 15.4a5.4 5.4 0 1 1 7.8 0"/><path d="M9.8 13.3a2.9 2.9 0 1 1 4.4 0"/></g><circle cx="12" cy="11" r="1.3" fill="#fff"/><path d="M11.2 13.5h1.6l-.3 5h-1z" fill="#fff"/>',
			self::YouTube    => '<rect x="4.5" y="7" width="15" height="10" rx="3" fill="#fff"/><path d="M10.6 9.6v4.8l4-2.4z" fill="#222"/>',
			self::Mixcloud   => '<g fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7.3 16.2a2.6 2.6 0 0 1-.3-5.2 3.8 3.8 0 0 1 7.3-.9 3 3 0 0 1 .3 6.1z"/><path d="M17 10.1a4 4 0 0 1 0 4.8M19.2 8.5a6.7 6.7 0 0 1 0 8"/></g>',
			self::Hearthis   => '<path fill="#fff" d="M12 18.3 6.4 12.8a3.6 3.6 0 0 1 5.1-5.1l.5.5.5-.5a3.6 3.6 0 0 1 5.1 5.1z"/><path fill="none" stroke="#222" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" d="M7.6 11.6h1.6l1.1-2 1.6 4.4 1.2-2.4h3.3"/>',
			self::Bandcamp   => '<path fill="#fff" d="M4.5 16.5 9 7.5h10.5L15 16.5z"/>',
			self::Twitch     => '<path fill="#fff" fill-rule="evenodd" d="M6.8 5 5.5 7.6v9.8h3.2v1.8h1.8l1.8-1.8h2.7l3.5-3.5V5zm10.4 8.3-2 2h-3.1l-1.8 1.8v-1.8H7.6V6.4h9.6zM10.5 8.4h1.4v4h-1.4zm3.5 0h1.4v4H14z"/>',
			self::TikTok     => '<path fill="#fff" d="M12.6 5h2.3c.2 1.8 1.4 3 3.2 3.2v2.3c-1.2 0-2.3-.4-3.2-1v5a4 4 0 1 1-4-4h.4v2.3h-.4a1.7 1.7 0 1 0 1.7 1.7z"/>',
			self::X          => '<path fill="#fff" d="M5.4 5.5h3.9l9.3 13h-3.9z"/><path fill="none" stroke="#fff" stroke-width="1.4" d="M18.2 5.5 5.8 18.5"/>',
			self::Mastodon   => '<path fill="#fff" d="M12 5c-3.2 0-5.4.7-5.8 3.3-.3 1.7-.2 3.7 0 5.1.5 3 2.5 4.3 6 4.5 1.1 0 2.2-.1 3.1-.4v-1.5c-1 .3-2.1.4-3.1.3-1.3-.1-2.2-.6-2.4-1.7 1.3.3 2.6.4 3.9.3 3.1-.2 4.5-1.3 4.8-3.4.2-1.4.2-2.9 0-3.8C18.1 5.7 15.2 5 12 5z"/><path fill="none" stroke="#222" stroke-width="1.2" d="M9.1 12.6V9.9c0-.8.5-1.3 1.2-1.3s1.2.5 1.2 1.3v1.5h1v-1.5c0-.8.5-1.3 1.2-1.3s1.2.5 1.2 1.3v2.7"/>',
			self::Bluesky    => '<path fill="#fff" d="M12 11c-1.1-2.1-3.9-5-5.7-5.4C5.3 5.4 5 6 5 6.9c0 .5.3 3.1.5 3.7.6 1.9 2.6 2.4 4.4 2.1-2.7.5-3.4 2-1.9 3.5 2.8 2.8 3.5-1 4-2.5.5 1.5 1.2 5.3 4 2.5 1.5-1.5.8-3-1.9-3.5 1.8.3 3.8-.2 4.4-2.1.2-.6.5-3.2.5-3.7 0-.9-.3-1.5-1.3-1.3-1.8.4-4.6 3.3-5.7 5.4z"/>',
			self::Telegram   => '<path fill="#fff" d="m4.6 11.4 14.2-5.6c.5-.2 1 .2.9.8l-2.4 11.2c-.1.6-.7.8-1.2.5l-3.6-2.6-1.9 1.8c-.2.2-.6.1-.6-.2l.2-3 6-5.5c.2-.2 0-.4-.3-.2l-7.4 4.6-3.8-1.2c-.5-.2-.5-.4-.1-.6z"/>',
			self::Website    => '<g fill="none" stroke="#fff" stroke-width="1.4"><circle cx="12" cy="12" r="6.6"/><ellipse cx="12" cy="12" rx="2.8" ry="6.6"/><path d="M5.4 12h13.2"/></g>',
			self::Mail       => '<rect x="5" y="7" width="14" height="10" rx="1.6" fill="#fff"/><path fill="none" stroke="#222" stroke-width="1.4" stroke-linejoin="round" d="m5.8 8 6.2 4.8L18.2 8"/>',
			self::Rss        => '<circle cx="8.5" cy="15.8" r="1.6" fill="#fff"/><g fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round"><path d="M7 11.7a5.6 5.6 0 0 1 5.6 5.6"/><path d="M7 7.3a10 10 0 0 1 10 10"/></g>',
		};
	}

	/**
	 * Background and glyph, ready for a 24 × 24 viewBox
	 */
	public function badge(): string
	{
		return self::BACKGROUND . $this->glyph();
	}

	/**
	 * Name of the matching custom icon in the Panel
	 */
	public function panelIcon(): string
	{
		return 'social-' . $this->value;
	}

	/**
	 * Options for the Panel `platform` select and `icon` toggles
	 */
	public static function options(): array
	{
		return array_map(
			fn (self $case) => [
				'value' => $case->value,
				'text'  => $case->label(),
				'icon'  => $case->panelIcon(),
			],
			self::cases()
		);
	}
}
