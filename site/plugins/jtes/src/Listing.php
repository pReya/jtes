<?php

namespace Jtes;

use Kirby\Cms\Page;
use Kirby\Cms\Pages;
use Kirby\Cms\Pagination;

/**
 * A paginated list of set articles plus the URLs
 * the "Mehr laden" button needs (HTML fallback and JSON representation).
 */
final readonly class Listing
{
	public function __construct(
		public Pages $items,
		public Pagination $pagination,
		public ?string $nextUrl,
		public ?string $nextJsonUrl,
	) {
	}

	public static function for(Page $page, Pages $sets, int $perPage = 6, array $query = []): self
	{
		$items      = $sets->paginate($perPage);
		$pagination = $items->pagination();
		$next       = $pagination->hasNextPage() ? $pagination->nextPage() : null;

		// the home page lives at "/", but its representation is "/home.json"
		$path = $page->isHomePage() ? '' : $page->id();

		return new self(
			items:       $items,
			pagination:  $pagination,
			nextUrl:     $next ? url($path, ['params' => ['page' => $next], 'query' => $query]) : null,
			nextJsonUrl: $next ? url($page->id() . '.json', ['params' => ['page' => $next], 'query' => $query]) : null,
		);
	}

	public function isEmpty(): bool
	{
		return $this->items->isEmpty();
	}

	/**
	 * Payload of the JSON representation
	 */
	public function toArray(): array
	{
		return [
			'html' => snippet('cards', ['items' => $this->items], return: true),
			'next' => $this->nextUrl,
			'nextJson' => $this->nextJsonUrl,
			'page' => $this->pagination->page(),
			'pages' => $this->pagination->pages(),
		];
	}
}
