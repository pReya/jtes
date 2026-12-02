<?php

use Kirby\Cms\Response;
use Kirby\Filesystem\F;
use Kirby\Toolkit\Str;

return [
	/**
	 * Artist pages for names without a real page under `artists`
	 * (see models/artist.php); real pages take precedence.
	 * Also serves the .json representation for the "more" button.
	 */
	[
		'pattern' => 'artists/(:any)',
		'action'  => function (string $slug) {
			$json = str_ends_with($slug, '.json');
			$slug = $json ? substr($slug, 0, -5) : $slug;

			if (page('artists/' . $slug) !== null) {
				$this->next();
			}

			$artist = site()->artistBySlug($slug);

			if ($artist === null) {
				$this->next();
			}

			return $artist->render(contentType: $json ? 'json' : 'html');
		},
	],

	/**
	 * Old WordPress permalinks, e.g. /2026/10/08/5129-danca-ritter-butzke-03-10-2026/,
	 * point to the article with the same slug; anything else 404s as usual
	 */
	[
		'pattern' => '(:num)/(:num)/(:num)/(:any)',
		'action'  => function (string $year, string $month, string $day, string $slug) {
			$page = site()->find('sets')?->children()->listed()->findBy('slug', $slug);

			if ($page !== null && in_array($page->intendedTemplate()->name(), ['set', 'festival'], true)) {
				return Response::redirect($page->url(), 301);
			}

			$this->next();
		},
	],

	/**
	 * Other old paths: site/config/redirects.php returns an array of
	 * old path => new path. The file is optional and not in Git.
	 */
	[
		'pattern' => '(:all)',
		'action'  => function (string $path) {
			$redirects = F::load(kirby()->root('config') . '/redirects.php', [], allowOutput: false);
			$target    = $redirects[trim($path, '/')] ?? null;

			if ($target !== null) {
				return Response::redirect(url($target), 301);
			}

			$this->next();
		},
	],

	/**
	 * Old WordPress tag archives go to the search for that tag
	 */
	[
		'pattern' => 'tag/(:any)',
		'action'  => function (string $slug) {
			// WordPress transliterates German umlauts (ä → ae), Str::slug() doesn't
			$german = fn (string $tag): string => Str::slug(strtr($tag, ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'Ä' => 'Ae', 'Ö' => 'Oe', 'Ü' => 'Ue', 'ß' => 'ss']));
			$tags   = site()->sets()->pluck('tags', ',', true);
			$match  = array_values(array_filter($tags, fn (string $tag) => in_array(Str::slug($slug), [Str::slug($tag), $german($tag)], true)));
			$query = $match[0] ?? str_replace('-', ' ', $slug);

			return Response::redirect(page('search')?->url(['query' => ['q' => $query]]) ?? url('search'), 301);
		},
	],
];
