<?php
/**
 * @var ArtistPage $page
 * @var Jtes\Listing $listing
 */
$links = $page->profileLinks();
?>
<?php snippet('layout', slots: true) ?>
	<header class="listing-header box">
		<h1 class="listing-header__title"><?= esc($page->title()) ?></h1>
		<?php if ($links !== []): ?>
		<ul class="chips" aria-label="Profile">
			<?php foreach ($links as $label => $url): ?>
			<li><a class="chip" href="<?= esc($url, 'attr') ?>" rel="noopener"><?= esc($label) ?></a></li>
			<?php endforeach ?>
		</ul>
		<?php endif ?>
	</header>

	<?php snippet('card-grid', ['listing' => $listing, 'empty' => 'Von diesem Artist gibt es noch kein Set.']) ?>
<?php endsnippet() ?>
