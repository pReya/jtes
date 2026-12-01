<?php

namespace Jtes;

use Kirby\Cms\Page;
use Kirby\Cms\StructureObject;

/**
 * The players of an article (`embeds` structure) and where they show.
 *
 * Every player is a row of the structure. The text can place one with
 * `(embed: soundcloud)`: the n-th tag for a provider shows that provider's
 * n-th row (provider words as in EmbedProvider::key()). All other rows
 * render below the text, in structure order.
 */
final class Embeds
{
	/**
	 * `(embed: <provider>` at the start of a tag; the HTML entity in
	 * Panel help texts, `(embed&#58; …)`, does not match
	 */
	private const TAG = '!\(embed:\s*([a-z0-9_-]+)!i';

	/**
	 * Adds the occurrence to every embed tag of a text, per provider:
	 * `(embed: soundcloud)` … `(embed: soundcloud)` becomes
	 * `(embed: soundcloud n: 1)` … `(embed: soundcloud n: 2)`.
	 * Runs before the KirbyTags of a text are parsed.
	 */
	public static function numberTags(string $text): string
	{
		$seen = [];

		return preg_replace_callback(self::TAG, function (array $match) use (&$seen): string {
			$key        = strtolower($match[1]);
			$seen[$key] = ($seen[$key] ?? 0) + 1;

			return $match[0] . ' n: ' . $seen[$key];
		}, $text);
	}

	/**
	 * The row shown by the n-th `(embed: <key>)` of the page's text
	 */
	public static function entry(Page $page, string $key, int $n): ?StructureObject
	{
		return self::byKey($page)[strtolower($key)][$n - 1] ?? null;
	}

	/**
	 * The rows no tag in the text places, in structure order
	 * @return list<\Kirby\Cms\StructureObject>
	 */
	public static function below(Page $page): array
	{
		preg_match_all(self::TAG, $page->content()->get('text')->value() ?? '', $matches);

		$placed = array_count_values(array_map('strtolower', $matches[1]));
		$rows   = [];

		foreach (self::rows($page) as $row) {
			$key = EmbedProvider::key($row->url()->value());

			if (($placed[$key] ?? 0) > 0) {
				$placed[$key]--;
				continue;
			}

			$rows[] = $row;
		}

		return $rows;
	}

	/**
	 * @return array<string, list<\Kirby\Cms\StructureObject>>
	 */
	private static function byKey(Page $page): array
	{
		$rows = [];

		foreach (self::rows($page) as $row) {
			$rows[EmbedProvider::key($row->url()->value())][] = $row;
		}

		return $rows;
	}

	/**
	 * @return list<\Kirby\Cms\StructureObject>
	 */
	private static function rows(Page $page): array
	{
		$rows = [];

		foreach ($page->content()->get('embeds')->toStructure() as $row) {
			if (trim($row->url()->value() ?? '') !== '') {
				$rows[] = $row;
			}
		}

		return $rows;
	}
}
