<?php

namespace Jtes;

/**
 * What kind of recording a set is (migration decision 9):
 * a performance in front of an audience, or everything else.
 */
enum SetType: string
{
	case Live = 'live';
	case Mix  = 'mix';

	public function label(): string
	{
		return match ($this) {
			self::Live => 'Live-Set',
			self::Mix  => 'Mix / Podcast',
		};
	}

	public static function options(): array
	{
		return array_map(
			fn (self $case) => ['value' => $case->value, 'text' => $case->label()],
			self::cases()
		);
	}
}
