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

namespace phpbbmodders\annualstar;

/**
 * Annual Star extension base
 *
 * Handles the switch from the old "rmcgirr83/annualstar" package name. The old
 * extension stored nothing in the database apart from its own extension
 * record, so that record is all there is to clean up.
 */
class ext extends \phpbb\extension\base
{
	/** Package name this extension used before the rename */
	const OLD_EXT_NAME = 'rmcgirr83/annualstar';

	/**
	 * Refuse to enable below the minimum phpBB and PHP versions, or while the
	 * old copy is still enabled.
	 *
	 * @return bool|string True if enableable, otherwise the reason
	 */
	public function is_enableable()
	{
		$language = $this->container->get('language');
		$language->add_lang('annualstar_install', 'phpbbmodders/annualstar');

		if (!$this->check_phpbb_version() || !$this->check_php_version())
		{
			return $language->lang('ANNUALSTAR_NOT_ENABLEABLE');
		}

		// Both copies would show a star on every post at once
		if ($this->container->get('ext.manager')->is_enabled(self::OLD_EXT_NAME))
		{
			return $language->lang('ANNUALSTAR_DISABLE_OLD', self::OLD_EXT_NAME);
		}

		return true;
	}

	/**
	 * Require phpBB 3.3.19 due to several security fixes in the phpBB software.
	 *
	 * @return bool
	 */
	protected function check_phpbb_version()
	{
		return phpbb_version_compare(PHPBB_VERSION, '3.3.19', '>=');
	}

	/**
	 * Requires PHP 8.1.0 or later.
	 *
	 * @return bool
	 */
	protected function check_php_version()
	{
		return PHP_VERSION_ID >= 80100;
	}

	/**
	 * Remove the old extension's record on first enable, then enable as usual.
	 *
	 * Only a disabled record is removed, so the old extension no longer shows
	 * in the ACP extensions list once its folder is deleted.
	 *
	 * @param mixed $old_state State returned by previous call of this method
	 * @return bool|string
	 */
	public function enable_step($old_state)
	{
		if ($old_state === false)
		{
			$db = $this->container->get('dbal.conn');
			$prefix = $this->container->getParameter('core.table_prefix');

			$db->sql_query('DELETE FROM ' . $prefix . "ext
				WHERE ext_name = '" . $db->sql_escape(self::OLD_EXT_NAME) . "'
					AND ext_active = 0");
		}

		return parent::enable_step($old_state);
	}
}
