<?php
/**
 * @var Kirby\Cms\Site $site
 * @var Kirby\Cms\Pages $slides
 * @var Jtes\Listing $listing
 */
?>
<?php snippet('layout', slots: true) ?>
	<h1 class="visually-hidden"><?= esc($site->title()) ?></h1>

	<?php if ($listing->pagination->isFirstPage()): ?>
	<div class="intro-row">
		<?php snippet('slider', ['slides' => $slides]) ?>

		<section class="about box" aria-label="Über uns">
			<?php if ($site->slogan()->isNotEmpty()): ?>
			<p class="about__slogan">„<?= esc($site->slogan()) ?>“</p>
			<?php endif ?>
			<?= $site->about() ?>
		</section>
	</div>
	<?php endif ?>

	<?php snippet('card-grid', ['listing' => $listing, 'infinite' => true]) ?>
<?php endsnippet() ?>
