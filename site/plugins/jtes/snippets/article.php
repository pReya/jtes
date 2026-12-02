<?php
/**
 * Article page shared by set and festival posts.
 * Template-specific details go into the `facts` slot
 * below the meta line and the `related` slot, which is shown
 * in the sidebar below the search.
 *
 * @var Kirby\Cms\Page $page
 * @var Kirby\Cms\File|null $cover
 * @var Kirby\Cms\Page|null $prev
 * @var Kirby\Cms\Page|null $next
 * @var Kirby\Template\Slots $slots
 */
?>
<?php snippet('layout', slots: true) ?>
	<?php snippet('page-box', slots: true) ?>
		<?php slot() ?>
		<article class="post">
			<header class="post__header">
				<h1 class="post__title"><?= esc($page->title()) ?></h1>
				<p class="post__meta">
					Gepostet am
					<time datetime="<?= date('c', $page->date()->toDate()) ?>"><b><?= $page->date()->toGermanDate('d. MMMM y') ?></b> um <b><?= $page->date()->toGermanDate('HH:mm') ?> Uhr</b></time>
					<?php if ($series = $page->seriesPage()): ?>
					in <a href="<?= $series->url() ?>"><?= esc($series->title()) ?></a>
					<?php endif ?>
				</p>
				<?= $slots->facts() ?>
			</header>

			<?php if ($cover): ?>
			<figure class="post__cover">
				<?php snippet('picture', [
					'image'  => $cover,
					'preset' => 'cover',
					'sizes'  => '(min-width: 1020px) 642px, calc(100vw - 36px)',
					'lazy'   => false,
				]) ?>
				<?php if ($cover->caption()->isNotEmpty()): ?>
				<figcaption class="post__caption"><?= esc($cover->caption()) ?></figcaption>
				<?php endif ?>
			</figure>
			<?php endif ?>

			<div class="post__text text">
				<?= $page->text()->kt() ?>
			</div>

			<?php // players not placed in the text with (embed: …) ?>
			<?php foreach (Jtes\Embeds::below($page) as $embed): ?>
			<?php snippet('embed', [
				'page'        => $page,
				'url'         => $embed->url()->value(),
				'unavailable' => $embed->unavailable()->toBool(),
			]) ?>
			<?php endforeach ?>

			<?php if ($page->tags()->isNotEmpty()): ?>
			<ul class="tags" aria-label="Tags">
				<?php foreach ($page->tags()->split() as $tag): ?>
				<li><a class="chip" href="<?= page('search')?->url(['query' => ['q' => $tag]]) ?>"><?= esc($tag) ?></a></li>
				<?php endforeach ?>
			</ul>
			<?php endif ?>

			<?php snippet('post-nav', ['prev' => $prev, 'next' => $next]) ?>
		</article>
		<?php endslot() ?>

		<?php slot('sidebar') ?>
		<?= $slots->related() ?>
		<?php endslot() ?>
	<?php endsnippet() ?>
<?php endsnippet() ?>
