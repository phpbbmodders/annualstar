<?php
/**
 *
 * Annual Star extension for the phpBB Forum Software package
 *
 * ACP module titles and log [English]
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
	'ACP_ANNUALSTAR'			=> 'Annual Star',
	'ACP_ANNUALSTAR_SETTINGS'	=> 'Annual Star settings',
	'LOG_ANNUALSTAR_SETTINGS'	=> '<strong>Altered Annual Star settings</strong>',
]);
