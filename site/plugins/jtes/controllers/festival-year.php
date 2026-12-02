<?php

use Jtes\Listing;

return fn (FestivalYearPage $page): array => [
	'listing' => Listing::for($page, $page->festivalSets()),
];
