<?php

use Kirby\Cms\Page;

return fn (Page $page): array => [
	// sets are sorted by date, so the previous sibling is the older post
	'prev'    => $page->prevListed(),
	'next'    => $page->nextListed(),
	'cover'   => $page->cover()->toFile(),
	'related' => $page instanceof SetPage ? $page->relatedSets() : null,
];
