<?php
/**
 * Shared body of all *.json content representations
 *
 * @var Jtes\Listing $listing
 */
echo json_encode($listing->toArray(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
