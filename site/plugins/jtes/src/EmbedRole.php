<?php

namespace Jtes;

/**
 * Role of a player in a post with several embeds (migration decision 7):
 * audio and video of the same gig, a set in several parts, or extras.
 */
enum EmbedRole: string
{
	case Listen = 'listen';
	case Watch  = 'watch';
	case Part   = 'part';
	case Extra  = 'extra';

	public function label(): string
	{
		return match ($this) {
			self::Listen => 'Hören',
			self::Watch  => 'Sehen',
			self::Part   => 'Weiterer Teil',
			self::Extra  => 'Bonus',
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
