<?php
/**
 * Scroll-snap slider. Works as a swipeable strip without JS;
 * the slider module adds buttons behaviour, keys and autoplay.
 *
 * @var Kirby\Cms\Pages $slides
 */
?>
<section class="slider" aria-roledescription="Karussell" aria-label="Empfohlene Sets" data-slider>
	<div class="slider__track" tabindex="0" data-slider-track>
		<?php foreach ($slides->values() as $i => $slide): ?>
		<article class="slider__slide" id="slide-<?= $i + 1 ?>" aria-roledescription="Folie" aria-label="<?= $i + 1 ?> von <?= $slides->count() ?>">
			<a class="slider__media" href="<?= $slide->url() ?>" tabindex="-1" aria-hidden="true">
				<?php snippet('picture', [
					'image'  => $slide->cover()->toFile(),
					'preset' => 'slide',
					'sizes'  => '(min-width: 1020px) 666px, calc(100vw - 36px)',
					'lazy'   => $i > 0,
				]) ?>
			</a>
			<h2 class="slider__title"><a href="<?= $slide->url() ?>"><?= esc($slide->title()) ?></a></h2>
		</article>
		<?php endforeach ?>
	</div>
	<button class="slider__button slider__button--prev" type="button" data-slider-prev hidden>
		<span class="visually-hidden">Vorherige Folie</span>
		<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M15 4.5L7.5 12l7.5 7.5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
	</button>
	<button class="slider__button slider__button--next" type="button" data-slider-next hidden>
		<span class="visually-hidden">Nächste Folie</span>
		<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M9 4.5l7.5 7.5L9 19.5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
	</button>
</section>
