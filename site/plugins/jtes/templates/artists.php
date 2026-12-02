<?php
/**
 * @var Kirby\Cms\Page $page
 * @var Kirby\Cms\Pages $artists
 */
?>
<?php snippet('layout', slots: true) ?>
	<header class="listing-header box">
		<h1 class="listing-header__title"><?= esc($page->title()) ?></h1>
		<?php if ($page->intro()->isNotEmpty()): ?>
		<div class="listing-header__intro"><?= $page->intro()->kt() ?></div>
		<?php endif ?>
	</header>

	<?php if ($artists->isEmpty()): ?>
	<p class="notice">Hier gibt es noch keine Artists.</p>
	<?php else: ?>
	<div class="box artist-index">
		<ul class="chips" aria-label="Artists">
			<?php foreach ($artists as $artist): ?>
			<li><a class="chip" href="<?= $artist->url() ?>"><?= esc($artist->title()) ?></a></li>
			<?php endforeach ?>
		</ul>
	</div>
	<?php endif ?>
<?php endsnippet() ?>
