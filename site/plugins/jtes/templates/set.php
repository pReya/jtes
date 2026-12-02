<?php
/**
 * @var SetPage $page
 * @var Kirby\Cms\File|null $cover
 * @var Kirby\Cms\Page|null $prev
 * @var Kirby\Cms\Page|null $next
 * @var Kirby\Cms\Pages|null $related
 */
?>
<?php snippet('article', compact('cover', 'prev', 'next'), slots: true) ?>
	<?php slot('facts') ?>
	<?php snippet('set-facts', ['set' => $page]) ?>
	<?php endslot() ?>

	<?php slot('related') ?>
	<?php if ($related?->isNotEmpty()): ?>
	<section class="related" aria-labelledby="related-title">
		<h2 class="related__title" id="related-title">Mehr von <?= esc($page->artistLine(' und ')) ?></h2>
		<ul class="related__list">
			<?php foreach ($related as $item): ?>
			<li><?php snippet('card-compact', ['item' => $item]) ?></li>
			<?php endforeach ?>
		</ul>
	</section>
	<?php endif ?>
	<?php endslot() ?>
<?php endsnippet() ?>
