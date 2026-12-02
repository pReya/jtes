<?php
/** @var Kirby\Cms\Page $page */
?>
<?php snippet('layout', slots: true) ?>
	<?php snippet('page-box', slots: true) ?>
		<article class="post">
			<h1 class="post__title"><?= esc($page->title()) ?></h1>
			<div class="post__text text">
				<?= $page->text()->kt() ?>
			</div>
		</article>
	<?php endsnippet() ?>
<?php endsnippet() ?>
