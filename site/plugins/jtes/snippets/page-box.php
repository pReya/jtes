<?php
/**
 * White content box with the search sidebar
 * (article pages and generic pages). Pages can add
 * to the sidebar below the search with a `sidebar` slot;
 * the content then goes into an explicit default slot().
 *
 * @var Kirby\Template\Slot|null $slot
 * @var Kirby\Template\Slots $slots
 */
?>
<div class="page-box">
	<div class="page-box__content">
		<?= $slot ?>
	</div>
	<aside class="page-box__sidebar" aria-label="Seitenleiste">
		<?php snippet('search-form') ?>
		<?= $slots->sidebar() ?>
	</aside>
</div>
