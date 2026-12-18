<?php
/**
 *
 * Annual Star extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\annualstar\migrations;

/**
 * Adds the display settings and their ACP page.
 */
class m1_settings extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['annualstar_display_mode']);
	}

	public static function depends_on()
	{
		return ['\phpbb\db\migration\data\v330\v330'];
	}

	public function update_data()
	{
		return [
			// 0 = one star with the number of years, 1 = one star per year
			['config.add', ['annualstar_display_mode', 0]],
			// Most stars shown in one-star-per-year mode; 0 = no limit
			['config.add', ['annualstar_max_stars', 0]],

			['module.add', ['acp', 'ACP_CAT_DOT_MODS', 'ACP_ANNUALSTAR']],
			['module.add', ['acp', 'ACP_ANNUALSTAR', [
				'module_basename'	=> '\phpbbmodders\annualstar\acp\main_module',
				'modes'				=> ['settings'],
			]]],
		];
	}
}
