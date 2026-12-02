<?php
/**
 * Responsive image with a srcset preset from the config
 *
 * @var Kirby\Cms\File|null $image
 * @var string $preset   card | slide | cover
 * @var string $sizes
 * @var bool $lazy
 * @var string|null $class
 */
if ($image === null) {
	return;
}

$lazy ??= true;

// fallback src and intrinsic size follow the 1x size of each preset
$fallback = match ($preset) {
	'card'  => $image->crop(618, 392),
	'slide' => $image->crop(1284, 606),
	default => $image->resize(1284),
};
?>
<img
	<?= attr([
		'class'         => $class ?? null,
		'src'           => $fallback->url(),
		'srcset'        => $image->srcset($preset),
		'sizes'         => $sizes,
		'width'         => $fallback->width(),
		'height'        => $fallback->height(),
		'alt'           => $image->alt()->value() ?? '',
		'loading'       => $lazy ? 'lazy' : null,
		'decoding'      => 'async',
		'fetchpriority' => $lazy ? null : 'high',
	]) ?>>
