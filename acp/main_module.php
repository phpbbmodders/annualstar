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
 * ACP module: hands the settings page to the ACP controller service
 */
class main_module
{
	/** @var string */
	public $u_action;

	/** @var string */
	public $tpl_name;

	/** @var string */
	public $page_title;

	/**
	 * @param string $id   Module id
	 * @param string $mode Module mode
	 */
	public function main($id, $mode)
	{
		global $phpbb_container;

		/** @var \phpbbmodders\annualstar\controller\acp_controller $acp_controller */
		$acp_controller = $phpbb_container->get('phpbbmodders.annualstar.controller.acp');

		$this->tpl_name = 'acp_annualstar';
		$this->page_title = $phpbb_container->get('language')->lang('ACP_ANNUALSTAR_SETTINGS');

		$acp_controller->set_page_url($this->u_action);
		$acp_controller->display_options();
	}
}
