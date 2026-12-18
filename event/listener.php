<?php
/**
 *
 * Annual Star extension for the phpBB Forum Software package
 *
 * @copyright (c) 2020 Richard McGirr
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\annualstar\event;

use phpbb\config\config;
use phpbb\language\language;
use phpbb\template\template;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Adds the annual star to posts and member profiles
 */
class listener implements EventSubscriberInterface
{
	/** Seconds in a year of membership (365 days) */
	const SECONDS_PER_YEAR = 31536000;

	/** @var config */
	protected $config;

	/** @var language */
	protected $language;

	/** @var template */
	protected $template;

	/**
	 * @param config   $config   Config object
	 * @param language $language Language object
	 * @param template $template Template object
	 */
	public function __construct(config $config, language $language, template $template)
	{
		$this->config = $config;
		$this->language = $language;
		$this->template = $template;
	}

	/**
	 * @return array
	 */
	public static function getSubscribedEvents()
	{
		return [
			'core.page_header'					=> 'page_header',
			'core.viewtopic_cache_guest_data'	=> 'viewtopic_cache_guest_data',
			'core.viewtopic_cache_user_data'	=> 'viewtopic_cache_user_data',
			'core.viewtopic_modify_post_row'	=> 'viewtopic_modify_post_row',
			'core.memberlist_view_profile'		=> 'memberlist_view_profile',
		];
	}

	/**
	 * Tell the templates which display style is in use.
	 */
	public function page_header()
	{
		$this->template->assign_var('S_ANNUALSTAR_PER_YEAR', (int) $this->config['annualstar_display_mode'] === 1);
	}

	/**
	 * Guests have no registration date.
	 *
	 * @param \phpbb\event\data $event
	 */
	public function viewtopic_cache_guest_data($event)
	{
		$array = $event['user_cache_data'];
		$array['user_regdate'] = '';
		$event['user_cache_data'] = $array;
	}

	/**
	 * Keep each poster's registration date in the viewtopic user cache.
	 *
	 * @param \phpbb\event\data $event
	 */
	public function viewtopic_cache_user_data($event)
	{
		$array = $event['user_cache_data'];
		$array['user_regdate'] = $event['row']['user_regdate'];
		$event['user_cache_data'] = $array;
	}

	/**
	 * Add the star to a post's author details.
	 *
	 * @param \phpbb\event\data $event
	 */
	public function viewtopic_modify_post_row($event)
	{
		$poster = $event['user_poster_data'];

		if ($poster['user_type'] == USER_IGNORE || empty($poster['user_regdate']))
		{
			return;
		}

		$star = $this->star_vars($poster['user_regdate']);

		if ($star)
		{
			$event['post_row'] = array_merge($event['post_row'], $star);
		}
	}

	/**
	 * Add the star to a member's profile.
	 *
	 * @param \phpbb\event\data $event
	 */
	public function memberlist_view_profile($event)
	{
		$star = $this->star_vars($event['member']['user_regdate']);

		if ($star)
		{
			$this->template->assign_vars($star);
		}
	}

	/**
	 * Template variables for a member's star.
	 *
	 * @param int|string $reg_date Registration date, Unix timestamp
	 * @return array Empty when the member has been registered for less than a year,
	 *               otherwise:
	 *               ANNUALSTAR_YEARS  full years of membership
	 *               ANNUALSTAR_TIER   colour tier: 1, 5, 10 or 20 years
	 *               ANNUALSTAR_TITLE  "N years of membership"
	 *               ANNUALSTAR_COUNT  stars to draw in one-star-per-year mode
	 *               ANNUALSTAR_MORE   years left over past the star limit
	 */
	protected function star_vars($reg_date)
	{
		$years = (int) ((time() - (int) $reg_date) / self::SECONDS_PER_YEAR);

		if ($years < 1)
		{
			return [];
		}

		$this->language->add_lang('annualstar', 'phpbbmodders/annualstar');

		// 0 means no limit
		$max_stars = (int) $this->config['annualstar_max_stars'];
		$count = ($max_stars > 0) ? min($years, $max_stars) : $years;

		return [
			'ANNUALSTAR_YEARS'	=> $years,
			'ANNUALSTAR_TIER'	=> $this->tier($years),
			'ANNUALSTAR_TITLE'	=> $this->language->lang('YEAR_OF_MEMBERSHIP', $years),
			'ANNUALSTAR_COUNT'	=> $count,
			'ANNUALSTAR_MORE'	=> $years - $count,
		];
	}

	/**
	 * Colour tier of the star; annualstar.css gives each tier its colour.
	 *
	 * @param int $years Full years of membership, at least 1
	 * @return int
	 */
	protected function tier($years)
	{
		foreach ([20, 10, 5] as $tier)
		{
			if ($years >= $tier)
			{
				return $tier;
			}
		}

		return 1;
	}
}
