<?php
/**
 * Privacy-friendly click-to-load player.
 * Nothing is requested from the provider until the visitor clicks;
 * without JS the placeholder simply links to the original page.
 *
 * Renders the given $url (a row of the page's `embeds` structure,
 * below the text or placed by the `(embed: …)` KirbyTag, or a category
 * page's playlist).
 * Unknown providers become a plain link, players marked as
 * unavailable show a note instead of the player.
 *
 * @var Kirby\Cms\Page|null $page null outside a page, e.g. when the Panel renders a help text
 * @var string $url
 * @var string|null $title
 * @var bool|null $unavailable
 */
use Jtes\EmbedProvider;

$url      = trim($url ?? '');
$title    ??= 'Player' . ($page ? ': ' . $page->title()->value() : '');
$provider = $url !== '' ? EmbedProvider::fromUrl($url) : null;
$iframe   = $provider?->iframe($url, $title);
$host     = $url !== '' ? preg_replace('/^www\./', '', (string)parse_url($url, PHP_URL_HOST)) : '';
?>
<?php if ($url === ''): ?>
<?php elseif ($provider === null || $iframe === null): ?>
<p class="embed-link"><a href="<?= esc($url, 'attr') ?>" rel="noopener">Auf <?= esc($host) ?> ansehen</a></p>
<?php elseif ($unavailable ?? false): ?>
<figure class="embed embed--unavailable">
	<div class="embed__placeholder">
		<p class="embed__provider"><?= $provider->label() ?></p>
		<p class="embed__text">Dieses Set ist bei <?= $provider->label() ?> leider nicht mehr verfügbar.</p>
		<a class="embed__link" href="<?= esc($provider->link($url), 'attr') ?>" rel="noopener">Trotzdem auf <?= $provider->label() ?> öffnen</a>
	</div>
</figure>
<?php else: ?>
<figure class="embed embed--<?= $provider->value ?>" data-embed>
	<div class="embed__placeholder">
		<p class="embed__provider"><?= $provider->label() ?></p>
		<p class="embed__text">
			Zum Anhören wird ein Player von <?= $provider->label() ?> geladen.
			Dabei werden Daten an <?= $provider->label() ?> übertragen.
		</p>
		<button class="button button--accent embed__load" type="button" data-embed-load hidden>Player laden</button>
		<a class="embed__link" href="<?= esc($provider->link($url), 'attr') ?>" rel="noopener">Auf <?= $provider->label() ?> öffnen</a>
	</div>
	<template data-embed-template data-provider="<?= $provider->value ?>"><?= $iframe ?></template>
</figure>
<?php endif ?>
