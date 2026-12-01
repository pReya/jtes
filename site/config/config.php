<?php

/**
 * Shared configuration for all environments.
 * Local development overrides live in config.localhost.php
 * (and config.127.0.0.1.php, which simply includes it).
 */
// Dates in the content are local wall-clock times ("2026-12-01 18:00:00").
// Without this PHP reads them as UTC on a default setup, and a scheduled
// post (site/plugins/jtes/bin/publish.php) would go live an hour or two late.
date_default_timezone_set('Europe/Berlin');

return [
	'debug' => false,

	'locale' => 'de_DE.utf-8',
	'date'   => ['handler' => 'intl'],

	// Panel sidebar: the default areas plus shortcuts into the Sets page
	'panel' => [
		'menu' => [
			'site' => [
				'current' => fn (): bool => str_starts_with(kirby()->path(), 'panel/site') || (str_contains(kirby()->path(), 'panel/pages/') && str_contains(kirby()->path(), 'pages/sets') === false),
			],
			'sets' => [
				'icon'    => 'audio',
				'label'   => 'Sets',
				'link'    => 'pages/sets',
				'current' => fn (): bool => str_contains(kirby()->path(), 'pages/sets') && get('tab') !== 'broken',
			],
			'broken-embeds' => [
				'icon'    => 'alert',
				'label'   => 'Defekte Player',
				'link'    => 'pages/sets?tab=broken',
				'current' => fn (): bool => str_contains(kirby()->path(), 'pages/sets') && get('tab') === 'broken',
			],
			'-',
			'users',
			'system',
		],
	],

	'thumbs' => [
		'driver'  => 'vips',
		'quality' => 78,
		'format'  => 'webp',
		'srcsets' => [
			// post cards: 309 × 196 at 1x
			'card' => [
				'320w' => ['width' => 320, 'height' => 203, 'crop' => true],
				'480w' => ['width' => 480, 'height' => 305, 'crop' => true],
				'640w' => ['width' => 640, 'height' => 406, 'crop' => true],
				'960w' => ['width' => 960, 'height' => 609, 'crop' => true],
			],
			// home slider: 642 × 303 at 1x
			'slide' => [
				'480w'  => ['width' => 480, 'height' => 227, 'crop' => true],
				'642w'  => ['width' => 642, 'height' => 303, 'crop' => true],
				'960w'  => ['width' => 960, 'height' => 453, 'crop' => true],
				'1284w' => ['width' => 1284, 'height' => 606, 'crop' => true],
			],
			// article cover: full content column, natural aspect ratio
			'cover' => [
				'480w'  => ['width' => 480],
				'642w'  => ['width' => 642],
				'960w'  => ['width' => 960],
				'1200w' => ['width' => 1200],
			],
		],
	],
];
