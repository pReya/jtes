<?php

return [
	'routes' => [
		/**
		 * Panel path of a page by uuid. A set's title and, while it is
		 * a draft, its slug follow its fields (see models/set.php),
		 * so after a save the Panel asks where the page went (index.js).
		 */
		[
			'pattern' => 'jtes/panel-path',
			'method'  => 'GET',
			'action'  => function (): array {
				$uuid = (string)$this->requestQuery('uuid');
				$page = $uuid !== '' ? $this->kirby()->page($uuid) : null;

				return ['path' => $page?->panel()->path()];
			},
		],
	],
];
