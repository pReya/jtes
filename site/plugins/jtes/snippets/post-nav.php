<?php
/**
 * Previous / next article links
 *
 * @var Kirby\Cms\Page|null $prev
 * @var Kirby\Cms\Page|null $next
 */
?>
<?php if ($prev || $next): ?>
<nav class="post-nav" aria-label="Weitere Beiträge" data-post-nav>
	<?php if ($prev): ?>
	<a class="post-nav__link post-nav__link--prev" href="<?= $prev->url() ?>" rel="prev" aria-keyshortcuts="ArrowLeft">
		<span class="post-nav__label">Vorheriger Post</span>
		<span class="post-nav__title"><?= esc($prev->title()) ?></span>
	</a>
	<?php endif ?>
	<?php if ($next): ?>
	<a class="post-nav__link post-nav__link--next" href="<?= $next->url() ?>" rel="next" aria-keyshortcuts="ArrowRight">
		<span class="post-nav__label">Nächster Post</span>
		<span class="post-nav__title"><?= esc($next->title()) ?></span>
	</a>
	<?php endif ?>
</nav>
<?php endif ?>
