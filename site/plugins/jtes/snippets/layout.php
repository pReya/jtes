<?php
/**
 * Base document. Usage:
 * <?php snippet('layout', slots: true) ?> … <?php endsnippet() ?>
 *
 * @var Kirby\Cms\Page $page
 * @var Kirby\Cms\Site $site
 * @var Kirby\Template\Slot|null $slot
 */
?>
<!doctype html>
<html lang="de">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php snippet('meta') ?>
	<meta name="color-scheme" content="light">
	<link rel="preload" href="<?= url('assets/fonts/source-sans-3-latin-wght-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="<?= url('assets/fonts/open-sans-condensed-latin-300-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
	<?= css(['assets/css/fonts.css', 'assets/css/main.css']) ?>
	<script>document.documentElement.classList.add('js')</script>
	<?= js('assets/js/main.js', ['type' => 'module']) ?>
	<link rel="icon" href="<?= url('assets/favicon.svg') ?>" type="image/svg+xml">
</head>
<body class="template-<?= $page->intendedTemplate()->name() ?>">
	<a class="skip-link" href="#main">Zum Inhalt springen</a>

	<div class="site">
		<header class="site-header">
			<?php snippet('logo') ?>
			<?php snippet('menu') ?>
		</header>

		<main id="main" class="site-main" tabindex="-1">
			<?= $slot ?>
		</main>

		<footer class="site-footer">
			<p>&copy; <?= date('Y') ?> <?= esc($site->title()) ?>
				<?php if ($imprint = page('impressum')): ?>
				· <a href="<?= $imprint->url() ?>"><?= esc($imprint->title()) ?></a>
				<?php endif ?>
			</p>
		</footer>
	</div>
</body>
</html>
