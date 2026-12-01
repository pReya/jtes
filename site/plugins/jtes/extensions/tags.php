<?php

use Jtes\Embeds;
use Kirby\Cms\Page;
use Kirby\Text\KirbyTag;
use Kirby\Toolkit\Html;

return [
	/**
	 * Link to an artist page inside a text, e.g.
	 * (artist: jou-nielsen text: Jou Nielsen)
	 * The slug is the artist's name as a slug (see ArtistPage::slugFor());
	 * plain text while no set names the artist.
	 */
	'artist' => [
		'attr' => ['text'],
		'html' => function (KirbyTag $tag): string {
			$slug   = trim($tag->value);
			$artist = $tag->kirby()->site()->artistBySlug($slug);
			$text   = $tag->text ?: ($artist?->title()->value() ?? $slug);

			return $artist ? Html::a($artist->url(), $text) : Html::encode($text);
		},
	],

	/**
	 * Places a player of the page's `embeds` structure inside the
	 * text, e.g. (embed: soundcloud): the n-th tag for a provider
	 * shows that provider's n-th row (see Jtes\Embeds; `n` is added
	 * by the kirbytags:before hook). URL and availability come from
	 * the row; the row is then not repeated below the text.
	 * Nothing is shown without a matching row.
	 */
	'embed' => [
		'attr' => ['title', 'n'],
		'html' => function (KirbyTag $tag): string {
			$page  = $tag->parent();
			$entry = $page instanceof Page
				? Embeds::entry($page, trim($tag->value), max(1, (int)$tag->n))
				: null;

			if ($entry === null) {
				return '';
			}

			$html = snippet('embed', [
				'page'        => $page,
				'url'         => $entry->url()->value(),
				'title'       => $tag->title ? 'Player: ' . $tag->title : null,
				'unavailable' => $entry->unavailable()->toBool(),
			], return: true);

			// a single line, so Markdown keeps the figure as one HTML block
			return trim(preg_replace('/\s*\n\s*/', ' ', $html));
		},
	],
];
