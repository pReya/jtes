<?php

use Kirby\Cms\Page;
use Kirby\Cms\Site;

return fn (Page $page, Site $site): array => [
	'artists' => $site->artists(),
];
