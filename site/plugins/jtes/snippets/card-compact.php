<?php
/**
 * Horizontal post card for narrow columns (sidebar):
 * small cover on the left, title and date on the right
 *
 * @var Kirby\Cms\Page $item
 */
?>
<article class="card-compact">
	<a class="card-compact__media" href="<?= $item->url() ?>" tabindex="-1" aria-hidden="true">
		<?php snippet('picture', [
			'image' => $item->cover()->toFile(),
			'preset' => 'card',
			'sizes' => '100px',
		]) ?>
	</a>
	<div class="card-compact__body">
		<h3 class="card-compact__title"><a href="<?= $item->url() ?>"><?= esc($item->title()) ?></a></h3>
		<time class="card-compact__date" datetime="<?= date('c', $item->date()->toDate()) ?>"><?= $item->date()->toGermanDate('d. MMMM y') ?></time>
	</div>
</article>
