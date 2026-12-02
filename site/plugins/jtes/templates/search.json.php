<?php
/** @var Jtes\Listing|null $listing */
if ($listing === null) {
	echo json_encode(['html' => '', 'next' => null, 'nextJson' => null]);
	return;
}

snippet('listing-json', ['listing' => $listing]);
