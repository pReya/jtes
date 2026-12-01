<?php

namespace Jtes;

/**
 * How exact the "gespielt am" date of a set is. Old titles often
 * only carry a month ("10.2012") or a year; the date field stores
 * the first day of that period and the precision says how to show it.
 */
enum DatePrecision: string
{
	case Day   = 'day';
	case Month = 'month';
	case Year  = 'year';

	/**
	 * Date as it appears in titles and facts, e.g. 03.10.2026, 10.2012, 2012
	 */
	public function format(int $timestamp): string
	{
		return date(match ($this) {
			self::Day   => 'd.m.Y',
			self::Month => 'm.Y',
			self::Year  => 'Y',
		}, $timestamp);
	}

	/**
	 * Value for <time datetime="…">
	 */
	public function machine(int $timestamp): string
	{
		return date(match ($this) {
			self::Day   => 'Y-m-d',
			self::Month => 'Y-m',
			self::Year  => 'Y',
		}, $timestamp);
	}
}
