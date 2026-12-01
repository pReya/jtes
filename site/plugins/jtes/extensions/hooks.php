<?php

use Jtes\Embeds;
use Kirby\Cms\Page;

/**
 * Set pages (see models/set.php): valid, unique numbers,
 * the next free number for new sets and a title derived
 * from the set fields. Other templates are left alone.
 */
return [
	'page.create:before' => function (Page $page, array $input): void {
		if ($page instanceof SetPage) {
			$page->ensureValidNumber($input['content']['number'] ?? null);
		}
	},

	'page.update:before' => function (Page $page, array $values, array $strings): void {
		if ($page instanceof SetPage) {
			$page->ensureValidNumber($strings['number'] ?? null);
		}
	},

	// number, title and (while a draft) slug follow the set fields
	'page.create:after' => function (Page $page): ?Page {
		return $page instanceof SetPage ? $page->syncTitle() : null;
	},

	'page.update:after' => function (Page $newPage): ?Page {
		return $newPage instanceof SetPage ? $newPage->syncTitle() : null;
	},

	// a duplicate must not keep the number of the original
	'page.duplicate:after' => function (Page $duplicatePage): ?Page {
		return $duplicatePage instanceof SetPage ? $duplicatePage->syncTitle(renumber: true) : null;
	},

	// Publishing an article whose date is in the future schedules it instead
	// (like WordPress): it goes back to draft with `scheduled` set, and
	// bin/publish.php publishes it once the date has passed
	'page.changeStatus:after' => function (Page $newPage, Page $oldPage): ?Page {
		$article = in_array($newPage->intendedTemplate()->name(), ['set', 'festival'], true);

		if ($article === false || $newPage->isDraft() || $oldPage->isDraft() === false) {
			return null;
		}

		if ($newPage->content()->get('date')->isEmpty() || $newPage->content()->get('date')->toDate() <= time()) {
			return null;
		}

		return $newPage->kirby()->impersonate(
			'kirby',
			fn (): Page => $newPage->changeStatus('draft')->update(['scheduled' => true])
		);
	},

	// (embed: soundcloud) tags learn which SoundCloud row they show, see Jtes\Embeds
	'kirbytags:before' => function (string|null $text): string {
		return Embeds::numberTags($text ?? '');
	},
];
