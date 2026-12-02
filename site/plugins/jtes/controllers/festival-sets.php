<?php

use Jtes\Listing;
use Kirby\Cms\Page;
use Kirby\Cms\Site;

return function (Page $page, Site $site): array {
	$sets = $site->sets()->template('festival');

	return [
		'years'   => $page->children()->listed(),
		'listing' => Listing::for($page, $sets),
	];
};
