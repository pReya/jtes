<?php
/** @var Kirby\Cms\Pages $items */
foreach ($items as $item) {
	snippet('card', ['item' => $item]);
}
