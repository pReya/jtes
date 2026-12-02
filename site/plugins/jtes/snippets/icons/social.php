<?php
/**
 * Small square social icons: white glyph on a dark rounded square,
 * or an uploaded image in the same size
 *
 * @var Jtes\SocialIcon|null $icon
 * @var Kirby\Cms\File|null $file
 */
?>
<?php if (($file ?? null) !== null): ?>
<img class="social__icon social__icon--file" src="<?= esc($file->url(), 'attr') ?>" width="22" height="22" alt="">
<?php else: ?>
<svg class="social__icon" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><?= Jtes\SocialIcon::BACKGROUND ?><?= $icon?->glyph() ?? Jtes\SocialIcon::FALLBACK ?></svg>
<?php endif ?>
