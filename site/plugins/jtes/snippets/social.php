<?php
use Jtes\SocialIcon;

/** @var Kirby\Cms\Site $site */
$profiles = $site->social()->toStructure();
?>
<?php if ($profiles->isNotEmpty()): ?>
<ul class="social">
	<?php foreach ($profiles as $profile): ?>
	<?php
	// precedence: uploaded file > chosen icon > the platform's icon
	$platform = $profile->platform()->value() ?? '';
	$default  = SocialIcon::tryFrom($platform);
	$icon     = SocialIcon::tryFrom($profile->icon()->value() ?? '') ?? $default;
	$label    = $profile->label()->or($default?->label() ?? ucfirst($platform))->value();
	?>
	<li>
		<a class="social__link" href="<?= esc($profile->url(), 'attr') ?>" rel="noopener" title="<?= esc($label) ?>">
			<?php snippet('icons/social', ['icon' => $icon, 'file' => $profile->iconFile()->toFile()]) ?>
			<span class="visually-hidden"><?= esc($label) ?></span>
		</a>
	</li>
	<?php endforeach ?>
</ul>
<?php endif ?>
