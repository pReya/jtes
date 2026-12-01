<?php

namespace Jtes;

use Kirby\Cms\App;
use Kirby\Http\Remote;
use Kirby\Http\Uri;
use Kirby\Toolkit\Html;
use Kirby\Toolkit\Str;
use Throwable;

/**
 * Third-party players we know how to embed.
 *
 * Embeds are never loaded before the visitor explicitly agrees:
 * the iframe markup is rendered into an inert <template> and only
 * inserted into the page by the embed module after a click.
 *
 * Besides public page URLs, the player and API URLs found in embed
 * codes are accepted too (e.g. w.soundcloud.com/player/?url=… or
 * api.soundcloud.com/tracks/…); normalize() turns them into the
 * URL the player expects.
 */
enum EmbedProvider: string
{
	case SoundCloud = 'soundcloud';
	case YouTube    = 'youtube';
	case Mixcloud   = 'mixcloud';
	case Vimeo      = 'vimeo';
	case Hearthis   = 'hearthis';

	public static function fromUrl(string $url): ?self
	{
		$host = Str::lower((string)(new Uri($url))->host());
		$is   = fn (string $domain): bool => $host === $domain || str_ends_with($host, '.' . $domain);

		return match (true) {
			$is('soundcloud.com')                                            => self::SoundCloud,
			$is('youtube.com'), $is('youtu.be'), $is('youtube-nocookie.com') => self::YouTube,
			$is('mixcloud.com')                                              => self::Mixcloud,
			$is('vimeo.com')                                                 => self::Vimeo,
			$is('hearthis.at')                                               => self::Hearthis,
			default                                                          => null,
		};
	}

	/**
	 * The provider word of a URL, as written in `(embed: soundcloud)`:
	 * a known provider's value, otherwise the domain without its TLD
	 * ("arte", "facebook", "be-at"). The migration exporter writes the
	 * same words (`embed_key()` in ../migration), keep both in sync.
	 */
	public static function key(string $url): string
	{
		if ($provider = self::fromUrl($url)) {
			return $provider->value;
		}

		$host   = Str::lower((string)parse_url(trim($url), PHP_URL_HOST));
		$labels = explode('.', preg_replace('/^www\./', '', $host));
		$key    = count($labels) >= 2 ? $labels[count($labels) - 2] : $labels[0];

		return $key !== '' ? $key : 'embed';
	}

	public function label(): string
	{
		return match ($this) {
			self::SoundCloud => 'SoundCloud',
			self::YouTube    => 'YouTube',
			self::Mixcloud   => 'Mixcloud',
			self::Vimeo      => 'Vimeo',
			self::Hearthis   => 'hearthis.at',
		};
	}

	/**
	 * Turns player/embed URLs into the canonical URL of the track or video:
	 * SoundCloud player URLs into their api.soundcloud.com target,
	 * YouTube embeds into watch URLs, Vimeo and Mixcloud players into
	 * their public pages. Unknown shapes are returned unchanged.
	 */
	public function normalize(string $url): string
	{
		$url   = trim($url);
		$parts = parse_url($url);

		if ($parts === false || isset($parts['host']) === false) {
			return $url;
		}

		$host = Str::lower($parts['host']);
		$path = $parts['path'] ?? '';
		parse_str($parts['query'] ?? '', $query);

		switch ($this) {
			case self::SoundCloud:
				// the player page wraps the actual target in its `url` parameter
				if ($host === 'w.soundcloud.com' && is_string($query['url'] ?? null)) {
					return $this->normalize($query['url']);
				}

				// API URLs, also with URN ids like soundcloud:tracks:123
				if ($host === 'api.soundcloud.com' && preg_match('!^/(tracks|playlists|users)/(?:soundcloud:\1:)?(\d+)!', rawurldecode($path), $m)) {
					return 'https://api.soundcloud.com/' . $m[1] . '/' . $m[2];
				}

				return $url;

			case self::YouTube:
				$id = match (true) {
					$host === 'youtu.be'                                    => trim($path, '/'),
					preg_match('!^/(?:embed|shorts|live|v)/([^/?#]+)!', $path, $m) === 1 => $m[1],
					is_string($query['v'] ?? null)                          => $query['v'],
					default                                                 => null,
				};

				return $id && preg_match('/^[\w-]{6,}$/', $id) ? 'https://www.youtube.com/watch?v=' . $id : $url;

			case self::Vimeo:
				if ($host === 'player.vimeo.com' && preg_match('!^/video/(\d+)!', $path, $m)) {
					return 'https://vimeo.com/' . $m[1];
				}

				return $url;

			case self::Mixcloud:
				if (str_starts_with($host, 'player-widget.') && is_string($query['feed'] ?? null)) {
					$feed = '/' . trim(rawurldecode($query['feed']), '/') . '/';
					return str_starts_with($feed, '//') ? $url : 'https://www.mixcloud.com' . $feed;
				}

				return $url;

			case self::Hearthis:
				// embed URLs carry the user/track path (or a numeric id) after /embed/
				if ($host === 'app.hearthis.at' && preg_match('!^/embed/(\d+|[^/]+/[^/]+)/!', $path, $m)) {
					return 'https://hearthis.at/' . $m[1] . '/';
				}

				return $url;
		}
	}

	/**
	 * URL for the "open on …" link. SoundCloud API URLs can't be
	 * opened in a browser, so they link to the standalone player.
	 */
	public function link(string $url): string
	{
		$url = $this->normalize($url);

		if ($this === self::SoundCloud && Str::lower((string)(new Uri($url))->host()) === 'api.soundcloud.com') {
			return $this->soundCloudPlayer($url, ['visual' => 'true']);
		}

		return $url;
	}

	/**
	 * Full iframe markup for the given public, player or API URL,
	 * built with Kirby's own embed helpers where available
	 */
	public function iframe(string $url, string $title): ?string
	{
		$url  = $this->normalize($url);
		$attr = [
			'title'   => $title,
			'loading' => 'lazy',
			'height'  => 450,
			'width'   => '100%',
		];

		return match ($this) {
			// switching the host makes Kirby build a privacy-enhanced player URL
			self::YouTube => Html::youtube(
				url: preg_replace('!^https?://(www\.|m\.)?youtube\.com!', 'https://www.youtube-nocookie.com', $url),
				attr: $attr
			),
			self::Vimeo => Html::vimeo($url, options: ['dnt' => 1], attr: $attr),
			self::SoundCloud => Html::iframe(
				$this->soundCloudPlayer($url, [
					'color'         => '#d28549',
					'auto_play'     => 'false',
					'visual'        => 'true',
					'show_comments' => 'false',
				]),
				[...$attr, 'allow' => 'autoplay']
			),
			self::Mixcloud => Html::iframe(
				'https://player-widget.mixcloud.com/widget/iframe/?' . http_build_query([
					'feed'  => (new Uri($url))->path()->toString(true),
					'light' => 1,
				]),
				[...$attr, 'allow' => 'autoplay']
			),
			// without a track id there is no player: the embed becomes a plain link
			self::Hearthis => ($id = $this->hearthisId($url)) === null ? null : Html::iframe(
				'https://app.hearthis.at/embed/' . $id . '/transparent_black/?' . http_build_query([
					'hcolor'      => 'd28549',
					'color'       => 'd28549',
					'style'       => 2,
					'block_size'  => 2,
					'block_space' => 1,
					'background'  => 1,
					'waveform'    => 0,
					'cover'       => 0,
					'autoplay'    => 0,
				]),
				// the player is built for 150px; from 300px on it switches to a
				// cover layout with stacked controls (see .embed--hearthis in main.css)
				[...$attr, 'allow' => 'autoplay', 'height' => 150, 'scrolling' => 'no']
			),
		};
	}

	/**
	 * Numeric track id for a hearthis URL. The embed player only takes
	 * ids, so page URLs (hearthis.at/user/track/) are looked up once
	 * through the public API and cached; a failed lookup is retried
	 * after an hour.
	 */
	private function hearthisId(string $url): ?string
	{
		$path = trim((new Uri($url))->path()->toString(), '/');

		// hearthis.at/123/ or hearthis.at/embed/123/
		if (preg_match('!^(?:embed/)?(\d+)$!', $path, $m) === 1) {
			return $m[1];
		}

		if (preg_match('!^[^/]+/[^/]+$!', $path) !== 1) {
			return null;
		}

		$cache = App::instance()->cache('jtes.site.hearthis');
		$id    = $cache->get($path);

		if ($id === null) {
			try {
				$data = Remote::get('https://api-v2.hearthis.at/' . $path . '/', ['timeout' => 5])->json();
				$id   = ctype_digit((string)($data['id'] ?? '')) ? (string)$data['id'] : '';
			} catch (Throwable) {
				$id = '';
			}

			$cache->set($path, $id, $id === '' ? 60 : 0);
		}

		return $id === '' ? null : $id;
	}

	/**
	 * w.soundcloud.com player URL for a public or API URL
	 */
	private function soundCloudPlayer(string $url, array $options = []): string
	{
		return 'https://w.soundcloud.com/player/?' . http_build_query(['url' => $url, ...$options]);
	}
}
