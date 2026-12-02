<?php

use Jtes\Listing;
use Kirby\Cms\Page;
use Kirby\Cms\Site;
use Kirby\Toolkit\Str;

return function (Page $page, Site $site): array {
	$query  = trim((string)get('q', ''));
	$fields = 'title|subtitle|event|venue|city|country|tags|text|excerpt';

	// Kirby's search matches any of the words; like the old WordPress
	// search, results must contain all of them (e.g. "Bucht der Träumer")
	$words = array_filter(
		preg_split('/\s+/u', Str::lower($query)),
		fn (string $word) => Str::length($word) >= 2
	);

	$results = $query === ''
		? null
		: $site->sets()
			->search($query, $fields)
			->filter(function (Page $set) use ($words): bool {
				$haystack = $set instanceof SetPage ? $set->searchText() : Str::lower($set->title()->value());

				foreach ($words as $word) {
					if (str_contains($haystack, $word) === false) {
						return false;
					}
				}

				return true;
			})
			->sortBy('date', 'desc');

	return [
		'query'   => $query,
		'listing' => $results ? Listing::for($page, $results, query: ['q' => $query]) : null,
		'total'   => $results?->count() ?? 0,
	];
};
