<?php

use Kirby\Cms\Page;
use Kirby\Cms\Pages;

return [
	/**
	 * All published set articles, newest first
	 */
	'sets' => function (): Pages {
		return $this->find('sets')?->children()->listed()->flip() ?? new Pages();
	},

	/**
	 * One artist page per name used in a published set, alphabetically:
	 * the real page where there is one, a virtual page otherwise
	 * (see models/artist.php). Needs the `artists` page.
	 */
	/**
	 * Drafts waiting for their publish date (`scheduled`, set when a
	 * post with a future date is published), the next one first
	 */
	'scheduledSets' => function (): Pages {
		return $this->find('sets')?->drafts()
			->filter(fn (Page $page) => $page->content()->get('scheduled')->toBool())
			->sortBy('date', 'asc') ?? new Pages();
	},

	/**
	 * Publishes every scheduled draft whose date has passed, the way
	 * the Panel does (status "listed", so rules and hooks apply), and
	 * switches its toggle off. Called by bin/publish.php from cron.
	 * @return array<string, string> page id → "published" or the error
	 */
	'publishScheduled' => function (): array {
		$results = [];

		foreach ($this->scheduledSets() as $page) {
			if ($page->date()->isEmpty() || $page->date()->toDate() > time()) {
				continue;
			}

			try {
				$this->kirby()->impersonate('kirby', function () use ($page): void {
					$page->changeStatus('listed')->update(['scheduled' => false]);
				});
				$results[$page->id()] = 'published';
			} catch (Throwable $e) {
				// e.g. a required field is empty: stays a scheduled draft, retried on the next run
				$results[$page->id()] = 'failed: ' . $e->getMessage();
			}
		}

		return $results;
	},

	/**
	 * Articles (drafts included) with at least one player marked
	 * as no longer available, newest first
	 */
	'setsWithBrokenEmbeds' => function (): Pages {
		return $this->find('sets')?->childrenAndDrafts()
			->filter(fn (Page $page) => $page->brokenEmbeds() !== [])
			->sortBy('date', 'desc') ?? new Pages();
	},

	'artists' => function (): Pages {
		$parent = $this->find('artists');

		if ($parent === null) {
			return new Pages();
		}

		$names = [];

		foreach ($this->sets() as $set) {
			if ($set instanceof SetPage) {
				foreach ($set->artistNames() as $name) {
					$names[ArtistPage::slugFor($name)] ??= $name;
				}
			}
		}

		$pages = array_map(fn (string $name) => $this->artist($name), $names);

		return (new Pages(array_filter($pages), $parent))->sortBy('title', 'asc');
	},

	/**
	 * Real artist pages (drafts included) by every slug they answer
	 * to: folder slug, title and aliases – built once per request
	 */
	'artistIndex' => function (): array {
		static $index = null;

		if ($index !== null) {
			return $index;
		}

		$index = [];

		foreach ($this->find('artists')?->childrenAndDrafts() ?? [] as $artist) {
			if ($artist instanceof ArtistPage) {
				foreach ([$artist->slug(), ...$artist->slugs()] as $slug) {
					$index[$slug] ??= $artist;
				}
			}
		}

		return $index;
	},

	/**
	 * The artist page for a name: the real page whose title or
	 * alias matches, otherwise a virtual one; null without an
	 * `artists` page or for an empty name
	 */
	'artist' => function (string $name): ?ArtistPage {
		$name   = trim($name);
		$slug   = ArtistPage::slugFor($name);
		$parent = $this->find('artists');

		if ($slug === '' || $parent === null) {
			return null;
		}

		return $this->artistIndex()[$slug] ?? ArtistPage::virtual($parent, $name);
	},

	/**
	 * The artist page for a URL slug: a real page (by folder slug,
	 * title or alias), otherwise a virtual page for the name spelled
	 * that way in a published set; null if no set names the artist
	 */
	'artistBySlug' => function (string $slug): ?ArtistPage {
		$slug = trim($slug);

		if ($slug === '') {
			return null;
		}

		if ($artist = $this->artistIndex()[$slug] ?? null) {
			return $artist;
		}

		foreach ($this->sets() as $set) {
			if ($set instanceof SetPage) {
				foreach ($set->artistNames() as $name) {
					if (ArtistPage::slugFor($name) === $slug) {
						return $this->artist($name);
					}
				}
			}
		}

		return null;
	},

	/**
	 * Distinct values of a set field across all sets (drafts included),
	 * sorted alphabetically – used as Panel suggestions
	 */
	'setValues' => function (string $field, string $separator = '|'): array {
		$values = $this->find('sets')
			?->childrenAndDrafts()
			->filterBy('intendedTemplate', 'set')
			->pluck($field, $separator, true) ?? [];

		$values = array_values(array_filter($values, fn (string $value) => $value !== ''));
		sort($values, SORT_NATURAL | SORT_FLAG_CASE);

		return $values;
	},
];
