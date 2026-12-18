<?php
/**
 *
 * Annual Star extension for the phpBB Forum Software package
 *
 * ACP settings page [English]
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'ACP_ANNUALSTAR_SETTINGS_EXPLAIN'		=> 'Choose how a member’s years of membership are shown in their posts and profile.',
	'ACP_ANNUALSTAR_DISPLAY'				=> 'Display',
	'ACP_ANNUALSTAR_DISPLAY_MODE'			=> 'Display style',
	'ACP_ANNUALSTAR_DISPLAY_MODE_EXPLAIN'	=> 'The star’s colour changes at 5, 10 and 20 years in both styles.',
	'ACP_ANNUALSTAR_SINGLE'					=> 'One star with the number of years in it',
	'ACP_ANNUALSTAR_PER_YEAR'				=> 'One star for each year of membership',
	'ACP_ANNUALSTAR_MAX_STARS'				=> 'Maximum number of stars',
	'ACP_ANNUALSTAR_MAX_STARS_EXPLAIN'		=> 'Only used with one star for each year. Past this number, the rest are shown as “+N”. Set to 0 for no limit.',
	'ACP_ANNUALSTAR_SAVED'					=> 'Annual Star settings saved.',
]);
