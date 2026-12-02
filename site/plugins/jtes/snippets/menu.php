<?php
/**
 * Main navigation with up to three levels and the social icons
 *
 * @var Kirby\Cms\Site $site
 */
?>
<nav class="menu" aria-label="Hauptmenü" data-menu>
	<button class="menu__toggle" type="button" aria-expanded="false" aria-controls="menu-list" hidden>
		<span class="menu__burger" aria-hidden="true"></span>
		<span>Menü</span>
	</button>

	<ul class="menu__list" id="menu-list">
		<?php snippet('menu-items', ['items' => $site->children()->listed(), 'level' => 1]) ?>
	</ul>

	<?php snippet('social') ?>
</nav>
