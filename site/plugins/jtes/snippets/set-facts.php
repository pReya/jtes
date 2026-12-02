<?php
/**
 * Number, artists, location, event, date and type of a set as one
 * compact row; the labels are for screen readers only
 *
 * @var SetPage $set
 */
$number   = $set->setNumber();
$artists  = $set->artists(); // ArtistPage[] – the names in $set->artistNames() order
$location = $set->locationLine();
$event    = trim($set->content()->get('event')->value() ?? '');
$date     = $set->recordedOn();
$type     = $set->setType();
$search   = page('search');
?>
<dl class="post__facts">
	<?php if ($number): ?>
	<div>
		<dt class="visually-hidden">Set-Nummer</dt>
		<dd><span aria-hidden="true">Set </span>#<?= $number ?></dd>
	</div>
	<?php endif ?>
	<?php if ($artists !== []): ?>
	<div>
		<dt class="visually-hidden">Artists</dt>
		<dd>
			<?php foreach ($artists as $i => $artist): ?>
			<?= $i > 0 ? ' &amp; ' : '' ?><a href="<?= $artist->url() ?>"><?= esc($artist->title()) ?></a>
			<?php endforeach ?>
		</dd>
	</div>
	<?php endif ?>
	<?php if ($event !== ''): ?>
	<div>
		<dt class="visually-hidden">Event</dt>
		<dd><a href="<?= $search?->url(['query' => ['q' => $event]]) ?>"><?= esc($event) ?></a></dd>
	</div>
	<?php endif ?>
	<?php if ($location !== ''): ?>
	<div>
		<dt class="visually-hidden">Ort</dt>
		<dd><a href="<?= $search?->url(['query' => ['q' => $set->content()->get('city')->or($set->content()->get('venue'))->value()]]) ?>"><?= esc($location) ?></a></dd>
	</div>
	<?php endif ?>
	<?php if ($date): ?>
	<div>
		<dt class="visually-hidden">Gespielt am</dt>
		<dd><time datetime="<?= $set->recordedPrecision()->machine($date) ?>"><?= $set->recordedLabel() ?></time></dd>
	</div>
	<?php endif ?>
	<?php if ($type): ?>
	<div>
		<dt class="visually-hidden">Art</dt>
		<dd><?= esc($type->label()) ?></dd>
	</div>
	<?php endif ?>
</dl>
