<?php

use Jtes\Listing;
use Kirby\Cms\Page;
use Kirby\Cms\Site;

return function (Page $page, Site $site): array {
	$tag  = trim($page->tag()->value() ?? '');
	$sets = $tag !== ''
		? $site->sets()->filter(fn (Page $set) => $set->hasTag($tag))
		: $site->sets();

	return [
		'listing' => Listing::for($page, $sets),
	];
};
