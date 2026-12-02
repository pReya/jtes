<?php
/**
 * The logo uploaded in the site settings, falling back
 * to the default logo in assets/images/logo.svg
 *
 * @var Kirby\Cms\Site $site
 */
$logo = $site->content()->get('logo')->toFile();
?>
<a class="brand" href="<?= $site->url() ?>" aria-label="<?= esc($site->title(), 'attr') ?> – zur Startseite" rel="home">
	<img class="brand__logo" src="<?= $logo?->url() ?? url('assets/images/logo.svg') ?>" alt="" width="<?= $logo?->width() ?: 505 ?>" height="<?= $logo?->height() ?: 106 ?>">
</a>
