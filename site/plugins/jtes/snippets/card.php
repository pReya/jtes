<?php
/**
 * One post card in the grid
 *
 * @var Kirby\Cms\Page $item
 */
?>
<article class="card">
	<a class="card__media" href="<?= $item->url() ?>" tabindex="-1" aria-hidden="true">
		<?php snippet('picture', [
			'image'  => $item->cover()->toFile(),
			'preset' => 'card',
			'sizes'  => '(min-width: 1020px) 321px, (min-width: 640px) calc(50vw - 30px), calc(100vw - 36px)',
		]) ?>
	</a>
	<div class="card__body">
		<h3 class="card__title"><a href="<?= $item->url() ?>"><?= esc($item->title()) ?></a></h3>
		<p class="card__excerpt"><?= esc($item->teaser(120)) ?></p>
	</div>
</article>
