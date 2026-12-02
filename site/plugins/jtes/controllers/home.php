<?php

use Jtes\Listing;
use Kirby\Cms\Page;
use Kirby\Cms\Site;

return function (Page $page, Site $site): array {
	$sets     = $site->sets();
	$featured = $page->featured()->toPages()->listed();

	return [
		// editors can pick slides; otherwise show the latest five
		'slides'  => $featured->isNotEmpty() ? $featured : $sets->limit(5),
		'listing' => Listing::for($page, $sets, perPage: $page->perPage()->toInt() ?: 6),
	];
};
