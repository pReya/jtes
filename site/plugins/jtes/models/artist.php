<?php

use Kirby\Cms\Page;
use Kirby\Cms\Pages;
use Kirby\Toolkit\Str;

/**
 * An artist (DJ, live act, b2b partner). Sets name their artists in
 * the `artists` field; a set links to an artist by name, not by page.
 * Every name gets an artist page automatically (a virtual page served
 * by the `artists/(:any)` route, see extensions/routes.php). A
 * real page under `artists` whose title or alias matches the name
 * adds profile links and other spellings (aliases).
 */
class ArtistPage extends Page
{
	/**
	 * A page for a name that has no real page: it only exists
	 * while rendering, nothing is written to the content folder
	 */
	public static function virtual(Page $parent, string $name): static
	{
		return static::factory([
			'slug'     => static::slugFor($name),
			'template' => 'artist',
			'model'    => 'artist',
			'parent'   => $parent,
			'content'  => ['title' => $name],
		]);
	}

	/**
	 * Normalised form of a name, the key sets and pages are matched by
	 */
	public static function slugFor(string $name): string
	{
		return Str::slug($name);
	}

	/**
	 * The title and the aliases (other spellings) as slugs
	 */
	public function slugs(): array
	{
		$names = [$this->title()->value(), ...$this->content()->get('aliases')->split('|')];

		return array_values(array_unique(array_filter(
			array_map(fn (string $name) => static::slugFor($name), $names),
			'strlen'
		)));
	}

	public function matches(string $name): bool
	{
		return in_array(static::slugFor($name), $this->slugs(), true);
	}

	/**
	 * All published sets of this artist, newest first
	 */
	public function sets(): Pages
	{
		$slugs = $this->slugs();

		return $this->site()->sets()->filter(
			fn (Page $set) => $set instanceof SetPage && array_intersect($slugs, $set->artistSlugs()) !== []
		);
	}

	/**
	 * Profile links that are set, platform => URL
	 */
	public function profileLinks(): array
	{
		$links = [];

		foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'soundcloud' => 'SoundCloud', 'website' => 'Website'] as $field => $label) {
			$url = trim($this->content()->get($field)->value() ?? '');

			if ($url !== '') {
				$links[$label] = $url;
			}
		}

		return $links;
	}
}
