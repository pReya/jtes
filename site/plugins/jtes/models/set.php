<?php

use Jtes\DatePrecision;
use Jtes\SetType;
use Kirby\Cms\Page;
use Kirby\Cms\Pages;
use Kirby\Cms\Structure;
use Kirby\Exception\DuplicateException;
use Kirby\Exception\InvalidArgumentException;
use Kirby\Toolkit\Str;

/**
 * A single DJ set. Its title is derived from the number, artists,
 * subtitle and recording date, unless an editor sets a title override.
 * The structured facts (venue, city, country, event, type) are data
 * for the facts line, search and related sets; the subtitle is the
 * editorial wording that appears in the title.
 */
class SetPage extends Page
{
	/**
	 * Title composed from the set fields, e.g.
	 * "#5133 Mira Kolb – Tresorhalle 03.10.2026".
	 * Empty parts are skipped. $number overrides the stored number.
	 */
	public function composedTitle(?int $number = null): string
	{
		$number ??= $this->setNumber();

		// joins the non-empty parts with single spaces
		$join = fn (string ...$parts): string => implode(' ', array_filter(array_map('trim', $parts), 'strlen'));

		$who   = $join($number ? '#' . $number : '', $this->artistLine());
		$where = $join($this->content()->get('subtitle')->value() ?? '', $this->recordedLabel());

		return $join($who, $where !== '' && $who !== '' ? '–' : '', $where);
	}

	/**
	 * Artist names from the `artists` field, in field order
	 */
	public function artistNames(): array
	{
		return array_values(array_filter(
			array_map('trim', $this->content()->get('artists')->split('|')),
			'strlen'
		));
	}

	/**
	 * The names as slugs, the key artists are matched by
	 * (cheaper than artists() when only membership matters)
	 */
	public function artistSlugs(): array
	{
		return array_values(array_unique(array_map(
			fn (string $name) => ArtistPage::slugFor($name),
			$this->artistNames()
		)));
	}

	/**
	 * An artist page per name: the real page with that name
	 * if there is one, otherwise a virtual one (see ArtistPage)
	 *
	 * @return ArtistPage[]
	 */
	public function artists(): array
	{
		return array_values(array_filter(array_map(
			fn (string $name) => $this->site()->artist($name),
			$this->artistNames()
		)));
	}

	/**
	 * Artist names joined for titles, e.g. "Mira Kolb & Jou Nielsen"
	 */
	public function artistLine(string $glue = ' & '): string
	{
		return implode($glue, $this->artistNames());
	}

	public function recordedOn(): ?int
	{
		return $this->content()->get('recordedOn')->toDate();
	}

	public function recordedPrecision(): DatePrecision
	{
		return DatePrecision::tryFrom($this->content()->get('recordedPrecision')->value() ?? '') ?? DatePrecision::Day;
	}

	/**
	 * Recording date as shown in the title, e.g. 03.10.2026, 10.2012 or 2012
	 */
	public function recordedLabel(): string
	{
		$date = $this->recordedOn();
		return $date ? $this->recordedPrecision()->format($date) : '';
	}

	public function setType(): ?SetType
	{
		return SetType::tryFrom($this->content()->get('setType')->value() ?? '');
	}

	/**
	 * Venue, city and country as one line; the country is left out
	 * for Germany, which is the default for this blog
	 */
	public function locationLine(): string
	{
		$parts = array_map(fn (string $field) => trim($this->content()->get($field)->value() ?? ''), ['venue', 'city', 'country']);

		if ($parts[2] === 'Deutschland') {
			$parts[2] = '';
		}

		return implode(', ', array_filter($parts, 'strlen'));
	}

	/**
	 * Players in editor order; the first one is the main player
	 */
	public function embeds(): Structure
	{
		return $this->content()->get('embeds')->toStructure();
	}

	/**
	 * Other sets by the same artists, newest first – replaces the old
	 * "Mehr Sets von X findest du HIER" search links
	 */
	public function relatedSets(int $limit = 6): Pages
	{
		$slugs = $this->artistSlugs();

		if ($slugs === []) {
			return new Pages();
		}

		return $this->site()->sets()
			->not($this)
			->filter(fn (Page $set) => $set instanceof self && array_intersect($slugs, $set->artistSlugs()) !== [])
			->limit($limit);
	}

	/**
	 * Everything the site search should match, in lower case
	 */
	public function searchText(): string
	{
		$fields = ['title', 'subtitle', 'event', 'venue', 'city', 'country', 'tags', 'excerpt', 'text'];
		$values = array_map(fn (string $field) => $this->content()->get($field)->value() ?? '', $fields);

		return Str::lower(implode(' ', [...$values, $this->artistLine(' ')]));
	}

	/**
	 * The editor's title override if set, otherwise the composed title
	 */
	public function effectiveTitle(?int $number = null): string
	{
		$override = trim($this->content()->get('titleOverride')->value() ?? '');
		return $override !== '' ? $override : $this->composedTitle($number);
	}

	/**
	 * Slug for the composed title, used when the set is created
	 */
	public function composedSlug(?int $number = null): string
	{
		return Str::slug($this->composedTitle($number));
	}

	public function setNumber(): ?int
	{
		$number = $this->content()->get('number')->toInt();
		return $number > 0 ? $number : null;
	}

	/**
	 * All sets next to this one, drafts included
	 */
	public function siblingSets(): Pages
	{
		return $this->parentModel()
			->childrenAndDrafts()
			->filter(fn (Page $page) => $page instanceof self)
			->not($this);
	}

	/**
	 * Highest number in use plus one
	 */
	public function nextNumber(): int
	{
		$numbers = $this->siblingSets()->values(fn (self $set) => $set->setNumber() ?? 0);
		return max([0, ...$numbers]) + 1;
	}

	/**
	 * Runs in the before hooks, so it also covers saves that skip the
	 * blueprint validation (`$page->update()` doesn't validate by default).
	 * An empty number is fine: the after hooks assign the next free one.
	 *
	 * @throws \Kirby\Exception\InvalidArgumentException If the number isn't a whole number ≥ 1
	 * @throws \Kirby\Exception\DuplicateException If another set already uses the number
	 */
	public function ensureValidNumber(mixed $number): void
	{
		if ($number === null || $number === '') {
			return;
		}

		$number = filter_var($number, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

		if ($number === false) {
			throw new InvalidArgumentException(
				message: 'Die Nummer muss eine ganze Zahl ab 1 sein.'
			);
		}

		$owner = $this->siblingSets()->filter(fn (self $set) => $set->setNumber() === $number)->first();

		if ($owner !== null) {
			throw new DuplicateException(
				message: 'Die Nummer ' . $number . ' ist schon vergeben: „' . $owner->title()->value() . '“.'
			);
		}
	}

	/**
	 * Assigns the next free number if none is set (or always
	 * with $renumber, e.g. for duplicates) and updates the title
	 * if it differs from the override or the composed one. While
	 * the set is a draft the slug follows the title too (artists are
	 * picked after the create dialog); published URLs stay stable.
	 *
	 * Uses update() instead of changeTitle(): when the Panel saves,
	 * the `changes` version still exists and changeTitle() would
	 * write to it, which is locked for any other (e.g. impersonated)
	 * user. Runs as the kirby user, as editors cannot change the
	 * title directly – they use the titleOverride field (see set.yml).
	 */
	public function syncTitle(bool $renumber = false): static
	{
		$number = $renumber ? $this->nextNumber() : $this->setNumber() ?? $this->nextNumber();
		$title  = $this->effectiveTitle($number);
		$values = [];

		if ($number !== $this->setNumber()) {
			$values['number'] = $number;
		}

		if ($title !== '' && $title !== $this->title()->value()) {
			$values['title'] = $title;
		}

		if ($values === []) {
			return $this;
		}

		return $this->kirby()->impersonate('kirby', function () use ($values, $title) {
			$page = $this->update($values);
			$slug = Str::slug($title);

			if ($page->isDraft() && $slug !== '' && $slug !== $page->slug()) {
				$page = $page->changeSlug($slug);
			}

			return $page;
		});
	}
}
