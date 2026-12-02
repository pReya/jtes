<?php
/**
 * @var Kirby\Cms\Page $page
 * @var Jtes\Listing $listing
 */
?>
<?php snippet('layout', slots: true) ?>
	<header class="listing-header box">
		<h1 class="listing-header__title"><?= esc($page->title()) ?></h1>
		<?php if ($page->intro()->isNotEmpty()): ?>
		<div class="listing-header__intro"><?= $page->intro()->kt() ?></div>
		<?php endif ?>
		<?php if ($page->embed()->isNotEmpty()): ?>
		<?php snippet('embed', ['page' => $page, 'url' => $page->embed()->value()]) ?>
		<?php endif ?>
	</header>

	<?php snippet('card-grid', ['listing' => $listing]) ?>
<?php endsnippet() ?>
