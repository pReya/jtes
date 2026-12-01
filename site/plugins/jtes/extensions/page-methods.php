<?php

use Kirby\Cms\Page;
use Kirby\Cms\Pages;
use Kirby\Toolkit\Html;
use Kirby\Toolkit\Str;

return [
	/**
	 * URLs of the page's players marked as no longer available
	 * (`unavailable` in the `embeds` structure)
	 * @return list<string>
	 */
	'brokenEmbeds' => function (): array {
		$urls = [];

		foreach ($this->content()->get('embeds')->toStructure() as $embed) {
			if ($embed->unavailable()->toBool() && $embed->url()->isNotEmpty()) {
				$urls[] = $embed->url()->value();
			}
		}

		return $urls;
	},

	/**
	 * The same as links, for the Panel list "Defekte Player" (sets.yml)
	 */
	'brokenEmbedLinks' => function (): string {
		return implode('<br>', array_map(
			fn (string $url) => Html::a($url, preg_replace('!^https?://(www\.)?!', '', $url), ['target' => '_blank', 'rel' => 'noopener']),
			$this->brokenEmbeds()
		));
	},

	/**
	 * Children shown in the main menu dropdowns.
	 * Page models (e.g. festival-year) override this.
	 */
	'menuItems' => function (): Pages {
		return $this->children()->listed();
	},

	/**
	 * Excerpt for cards and meta descriptions,
	 * falling back to the beginning of the text
	 */
	'teaser' => function (int $chars = 140): string {
		$excerpt = $this->content()->get('excerpt');
		$source  = $excerpt->isNotEmpty()
			? $excerpt->value()
			// players from (embed: …) tags are no teaser material
			: preg_replace('!<figure class="embed[\s"].*?</figure>!s', '', $this->text()->kirbytext()->value());

		// plain text; templates escape it on output
		return html_entity_decode(Str::excerpt($source, $chars), ENT_QUOTES | ENT_HTML5, 'UTF-8');
	},

	/**
	 * Case-insensitive check of the `tags` field
	 */
	'hasTag' => function (string $tag): bool {
		foreach ($this->tags()->split() as $value) {
			if (Str::lower($value) === Str::lower($tag)) {
				return true;
			}
		}

		return false;
	},

	/**
	 * The listing page an article belongs to, shown in its header:
	 * festival articles belong to the festival overview, other sets
	 * to the first tag page (template `category`) whose tag they carry
	 */
	'seriesPage' => function (): ?Page {
		if ($this->intendedTemplate()->name() === 'festival') {
			return $this->site()->pages()->template('festival-sets')->first();
		}

		foreach ($this->site()->pages()->template('category') as $listing) {
			if ($this->hasTag($listing->tag()->value() ?? '')) {
				return $listing;
			}
		}

		return null;
	},
];
