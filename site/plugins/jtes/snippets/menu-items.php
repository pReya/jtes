<?php
/**
 * Recursive menu level
 *
 * @var Kirby\Cms\Pages $items
 * @var int $level
 */
$maxLevel = 3;
?>
<?php foreach ($items as $item): ?>
<?php
	$children = $level < $maxLevel ? $item->menuItems() : null;
	$hasSub   = $children?->isNotEmpty() ?? false;
	$subId    = 'sub-' . str_replace('/', '-', $item->id());
	$current  = $item->isActive() || ($item->isHomePage() && page()->isHomePage());
?>
<li class="menu__item menu__item--level-<?= $level ?><?= $hasSub ? ' has-sub' : '' ?><?= $item->isOpen() ? ' is-open' : '' ?>">
	<a class="menu__link" href="<?= $item->url() ?>"<?= $current ? ' aria-current="page"' : '' ?>><?= esc($item->title()) ?></a>
	<?php if ($hasSub): ?>
	<button class="menu__sub-toggle" type="button" aria-expanded="false" aria-controls="<?= $subId ?>">
		<span class="visually-hidden">Untermenü <?= esc($item->title()) ?></span>
		<svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path d="M3.5 6l4.5 4.5L12.5 6" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>
	</button>
	<ul class="menu__sub menu__sub--level-<?= $level + 1 ?>" id="<?= $subId ?>">
		<?php snippet('menu-items', ['items' => $children, 'level' => $level + 1]) ?>
	</ul>
	<?php endif ?>
</li>
<?php endforeach ?>
