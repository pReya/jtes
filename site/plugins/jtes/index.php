<?php

use Kirby\Cms\App as Kirby;
use Kirby\Filesystem\Dir;
use Kirby\Filesystem\F;

load([
	'Jtes\\DatePrecision' => 'src/DatePrecision.php',
	'Jtes\\EmbedProvider' => 'src/EmbedProvider.php',
	'Jtes\\EmbedRole'     => 'src/EmbedRole.php',
	'Jtes\\Embeds'        => 'src/Embeds.php',
	'Jtes\\Listing'       => 'src/Listing.php',
	'Jtes\\SetType'       => 'src/SetType.php',
	'Jtes\\SocialIcon'    => 'src/SocialIcon.php',
	'ArtistPage'          => 'models/artist.php',
	'FestivalYearPage'    => 'models/festival-year.php',
	'SetPage'             => 'models/set.php',
], __DIR__);

/**
 * The whole site lives in this plugin. Kirby would find blueprints,
 * templates, snippets and controllers by file name in the site folder;
 * here they are registered under the same names instead, e.g.
 * blueprints/pages/set.yml as "pages/set", templates/home.json.php as
 * "home.json" and snippets/icons/social.php as "icons/social".
 *
 * @return array<string, string> name → file
 */
$files = function (string $folder, string $extension): array {
	$root  = __DIR__ . '/' . $folder;
	$files = [];

	foreach (Dir::exists($root) ? Dir::index($root, true) : [] as $path) {
		if (F::extension($path) === $extension) {
			$files[substr($path, 0, -strlen($extension) - 1)] = $root . '/' . $path;
		}
	}

	return $files;
};

Kirby::plugin('jtes/site', [
	'options' => [
		// hearthis track ids, see Jtes\EmbedProvider::hearthisId()
		'cache.hearthis' => true,
	],

	// routes, hooks, tags and methods, one file per kind
	'siteMethods'  => require __DIR__ . '/extensions/site-methods.php',
	'pageMethods'  => require __DIR__ . '/extensions/page-methods.php',
	'fieldMethods' => require __DIR__ . '/extensions/field-methods.php',
	'hooks'        => require __DIR__ . '/extensions/hooks.php',
	'tags'         => require __DIR__ . '/extensions/tags.php',
	'api'          => require __DIR__ . '/extensions/api.php',
	'routes'       => require __DIR__ . '/extensions/routes.php',

	'templates'   => $files('templates', 'php'),
	'snippets'    => $files('snippets', 'php'),
	// a controller is registered as its closure, not as a file
	'controllers' => array_map(fn (string $file) => require $file, $files('controllers', 'php')),
	'pageModels'  => [
		'artist'        => ArtistPage::class,
		'festival-year' => FestivalYearPage::class,
		'set'           => SetPage::class,
	],

	'blueprints' => [
		...$files('blueprints', 'yml'),
		...require __DIR__ . '/extensions/blueprints.php',
	],
]);
