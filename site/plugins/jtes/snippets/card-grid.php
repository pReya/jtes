<?php
/**
 * Card grid with a progressively enhanced "Mehr laden" link
 *
 * @var Jtes\Listing $listing
 * @var string|null $empty
 * @var bool|null $infinite Load the next page automatically when scrolled into view
 */
?>
<?php if ($listing->isEmpty()): ?>
<p class="notice"><?= esc($empty ?? 'Hier gibt es noch keine Sets.') ?></p>
<?php else: ?>
<div class="cards" id="cards" data-cards>
	<?php snippet('cards', ['items' => $listing->items]) ?>
</div>

<?php if ($listing->nextUrl): ?>
<nav class="load-more" aria-label="Weitere Sets">
	<a class="button load-more__button" href="<?= $listing->nextUrl ?>" data-load-more="<?= $listing->nextJsonUrl ?>" aria-controls="cards"<?= ($infinite ?? false) ? ' data-infinite' : '' ?>>Mehr laden</a>
	<p class="load-more__status visually-hidden" role="status" aria-live="polite"></p>
</nav>
<?php endif ?>
<?php endif ?>
