<?php

use Jtes\EmbedRole;
use Jtes\SetType;
use Jtes\SocialIcon;

/**
 * Field blueprints whose options come from the enums in src/
 * (the blueprint files are in blueprints/)
 */
return [
	'fields/set-type' => fn () => [
		'type'    => 'select',
		'label'   => 'Art',
		'options' => SetType::options(),
		'width'   => '1/2',
		'help'    => 'Live: vor Publikum in Club, Festival oder Party. Mix: Podcast, Radio, Studio, Stream.',
	],

	'fields/embed-role' => fn () => [
		'type'    => 'select',
		'label'   => 'Rolle',
		'options' => EmbedRole::options(),
		'width'   => '1/3',
		'help'    => 'Nur relevant bei mehreren Playern.',
	],

	// social profiles (site.yml): platform and icon choices from the enum,
	// shown with the Panel icons registered in index.js
	'fields/social-platform' => fn () => [
		'type'     => 'select',
		'label'    => 'Plattform',
		'required' => true,
		'options'  => SocialIcon::options(),
		'help'     => 'Bestimmt Name und Icon, solange unten nichts anderes gewählt ist.',
		'width'    => '1/2',
	],
	'fields/social-icon' => fn () => [
		'type'    => 'toggles',
		'label'   => 'Icon',
		'labels'  => false,
		'columns' => 9,
		'options' => [
			['value' => '', 'text' => 'Wie Plattform', 'icon' => 'undo'],
			...SocialIcon::options(),
		],
	],
];
