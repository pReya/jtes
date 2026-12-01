<?php

use Kirby\Cms\Page;
use Kirby\Cms\Pages;

/**
 * A festival year (e.g. "2026") does not own articles itself;
 * editors pick set articles from the blog for it.
 */
class FestivalYearPage extends Page
{
	/**
	 * The picked articles, in the order chosen in the Panel
	 */
	public function festivalSets(): Pages
	{
		return $this->content()->get('sets')->toPages()->listed();
	}

	/**
	 * The main menu shows the picked articles as third level
	 */
	public function menuItems(): Pages
	{
		return $this->festivalSets();
	}
}
