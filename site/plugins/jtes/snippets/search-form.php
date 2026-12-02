<?php
/** @var string|null $query */
$searchPage = page('search');
?>
<form class="search-form" role="search" action="<?= $searchPage?->url() ?? url('search') ?>" method="get">
	<label class="search-form__label" for="search-input">Suchen:</label>
	<div class="search-form__row">
		<input class="search-form__input" id="search-input" type="search" name="q" value="<?= esc($query ?? get('q', ''), 'attr') ?>" autocomplete="off" required>
		<button class="search-form__button" type="submit">Suchen</button>
	</div>
</form>
