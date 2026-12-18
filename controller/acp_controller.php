<?php
/**
 *
 * Annual Star extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\annualstar\controller;

use phpbb\config\config;
use phpbb\language\language;
use phpbb\log\log_interface;
use phpbb\request\request;
use phpbb\template\template;
use phpbb\user;

/**
 * ACP settings page: display style and the star limit
 */
class acp_controller
{
	/** @var config */
	protected $config;

	/** @var language */
	protected $language;

	/** @var log_interface */
	protected $log;

	/** @var request */
	protected $request;

	/** @var template */
	protected $template;

	/** @var user */
	protected $user;

	/** @var string URL of this ACP page */
	protected $u_action;

	/**
	 * @param config        $config
	 * @param language      $language
	 * @param log_interface $log
	 * @param request       $request
	 * @param template      $template
	 * @param user          $user
	 */
	public function __construct(config $config, language $language, log_interface $log, request $request, template $template, user $user)
	{
		$this->config = $config;
		$this->language = $language;
		$this->log = $log;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
	}

	/**
	 * @param string $u_action URL of this ACP page
	 */
	public function set_page_url($u_action)
	{
		$this->u_action = $u_action;
	}

	/**
	 * Show the settings form and save it when submitted.
	 */
	public function display_options()
	{
		$this->language->add_lang('acp_annualstar', 'phpbbmodders/annualstar');

		add_form_key('phpbbmodders_annualstar_acp');

		if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key('phpbbmodders_annualstar_acp'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			// Anything other than 1 falls back to the single star
			$display_mode = $this->request->variable('annualstar_display_mode', 0) === 1 ? 1 : 0;
			$max_stars = max(0, $this->request->variable('annualstar_max_stars', 0));

			$this->config->set('annualstar_display_mode', $display_mode);
			$this->config->set('annualstar_max_stars', $max_stars);

			$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'LOG_ANNUALSTAR_SETTINGS');

			trigger_error($this->language->lang('ACP_ANNUALSTAR_SAVED') . adm_back_link($this->u_action));
		}

		$this->template->assign_vars([
			'S_ANNUALSTAR_PER_YEAR'	=> (int) $this->config['annualstar_display_mode'] === 1,
			'ANNUALSTAR_MAX_STARS'	=> (int) $this->config['annualstar_max_stars'],
			'U_ACTION'				=> $this->u_action,
		]);
	}
}
