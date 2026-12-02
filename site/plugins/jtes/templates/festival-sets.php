<?php
/**
 * @var Kirby\Cms\Page $page
 * @var Kirby\Cms\Pages $years
 * @var Jtes\Listing $listing
 */
?>
<?php snippet('layout', slots: true) ?>
	<header class="listing-header box">
		<h1 class="listing-header__title"><?= esc($page->title()) ?></h1>
		<?php if ($page->intro()->isNotEmpty()): ?>
		<div class="listing-header__intro"><?= $page->intro()->kt() ?></div>
		<?php endif ?>
		<?php if ($years->isNotEmpty()): ?>
		<ul class="chips" aria-label="Jahrgänge">
			<?php foreach ($years as $year): ?>
			<li><a class="chip" href="<?= $year->url() ?>"><?= esc($year->title()) ?></a></li>
			<?php endforeach ?>
		</ul>
		<?php endif ?>
	</header>

	<?php snippet('card-grid', ['listing' => $listing]) ?>
<?php endsnippet() ?>
