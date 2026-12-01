<?php

use Kirby\Content\Field;

return [
	/**
	 * Formats a date field with an ICU pattern in German,
	 * e.g. "d. MMMM y" → "13. September 2026"
	 */
	'toGermanDate' => function (Field $field, string $pattern = 'd. MMMM y'): string {
		$timestamp = $field->toDate();

		if ($timestamp === null) {
			return '';
		}

		$formatter = new IntlDateFormatter(
			locale:   'de_DE',
			dateType: IntlDateFormatter::NONE,
			timeType: IntlDateFormatter::NONE,
			timezone: date_default_timezone_get(),
			pattern:  $pattern,
		);

		return $formatter->format($timestamp) ?: '';
	},
];
