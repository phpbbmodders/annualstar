<?php
/**
 *
 * Annual Star extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\annualstar\acp;

/**
 * ACP module information
 */
class main_info
{
	public function module()
	{
		return [
			'filename'	=> '\phpbbmodders\annualstar\acp\main_module',
			'title'		=> 'ACP_ANNUALSTAR',
			'modes'		=> [
				'settings'	=> [
					'title'	=> 'ACP_ANNUALSTAR_SETTINGS',
					'auth'	=> 'ext_phpbbmodders/annualstar && acl_a_board',
					'cat'	=> ['ACP_ANNUALSTAR'],
				],
			],
		];
	}
}
