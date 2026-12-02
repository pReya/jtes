<?php

/**
 * Publishes scheduled posts: drafts under `sets` with "Geplant
 * veröffentlichen" switched on whose date has passed (see
 * `site()->publishScheduled()` in ../extensions/site-methods.php). Run it from cron,
 * e.g. every minute:
 *
 * * * * * * php /path/to/site/plugins/jtes/bin/publish.php >> /path/to/publish.log 2>&1
 *
 * Prints one line per post it handled and nothing otherwise; the exit
 * code is 1 if a post could not be published (it is retried next run).
 */

use Kirby\Cms\App;

if (PHP_SAPI !== 'cli') {
	exit(1);
}

$index = dirname(__DIR__, 4);

require $index . '/kirby/bootstrap.php';

$kirby   = new App(['roots' => ['index' => $index]]);
$results = $kirby->site()->publishScheduled();
$failed  = false;

foreach ($results as $id => $result) {
	echo date('Y-m-d H:i:s') . ' ' . $id . ': ' . $result . "\n";
	$failed = $failed || $result !== 'published';
}

exit($failed ? 1 : 0);
