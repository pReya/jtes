<?php

use Jtes\Listing;

return fn (ArtistPage $page): array => [
	'listing' => Listing::for($page, $page->sets()),
];
