<?php
/**
 * @var string $query
 * @var Jtes\Listing|null $listing
 * @var int $total
 */
?>
<?php snippet('layout', slots: true) ?>
	<header class="listing-header box">
		<h1 class="listing-header__title">
			<?php if ($query === ''): ?>
			Suche
			<?php else: ?>
			<?= $total ?> <?= $total === 1 ? 'Ergebnis' : 'Ergebnisse' ?> für „<?= esc($query) ?>“
			<?php endif ?>
		</h1>
		<?php snippet('search-form', ['query' => $query]) ?>
	</header>

	<?php if ($listing): ?>
	<?php snippet('card-grid', ['listing' => $listing, 'empty' => 'Leider nichts gefunden. Versuch es mit einem anderen Namen oder Club.']) ?>
	<?php endif ?>
<?php endsnippet() ?>
