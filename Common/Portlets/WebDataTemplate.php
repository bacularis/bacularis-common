<?php
/*
 * Bacularis - Bacula web interface
 *
 * Copyright (C) 2021-2026 Marcin Haba
 *
 * The main author of Bacularis is Marcin Haba, with contributors, whose
 * full list can be found in the AUTHORS file.
 *
 * You may use this file and others of this release according to the
 * license defined in the LICENSE file, which includes the Affero General
 * Public License, v3.0 ("AGPLv3") and some additional permissions and
 * terms pursuant to its AGPLv3 Section 7.
 */

namespace Bacularis\Common\Portlets;

use Bacularis\Common\Modules\Miscellaneous;
use Prado\Exceptions\TInvalidDataValueException;
use Prado\Prado;
use Prado\TPropertyValue;
use Prado\Web\UI\ActiveControls\TCallback;
use Prado\Web\UI\ActiveControls\TCallbackEventParameter;

/**
 * Base control for asynchronously loaded web data portlets.
 * Concrete templates provide a root element with this control's ClientID.
 *
 * @author Marcin Haba <marcin.haba@bacula.pl>
 * @category Control
 */
abstract class WebDataTemplate extends DataTemplate
{
	private const AUTO_REFRESH = 'AutoRefresh';
	private const REFRESH_INTERVAL = 'RefreshInterval';
	private const COMPACT = 'Compact';
	private const SHOW_DETAILS = 'ShowDetails';
	private const SHOW_HEADER = 'ShowHeader';

	/**
	 * Callback owned by this control instance.
	 *
	 * @var TCallback
	 */
	private $data_callback;

	/**
	 * Set whether automatic refreshing is enabled.
	 *
	 * @param mixed $auto_refresh automatic refreshing flag
	 */
	public function setAutoRefresh($auto_refresh): void
	{
		$auto_refresh = TPropertyValue::ensureBoolean($auto_refresh);
		$this->setViewState(self::AUTO_REFRESH, $auto_refresh);
	}

	/**
	 * Get the automatic refreshing flag.
	 *
	 * @return bool automatic refreshing flag
	 */
	public function getAutoRefresh(): bool
	{
		return $this->getViewState(self::AUTO_REFRESH, false);
	}

	/**
	 * Set the automatic refresh interval in seconds.
	 *
	 * @param mixed $refresh_interval refresh interval in seconds
	 */
	public function setRefreshInterval($refresh_interval): void
	{
		$refresh_interval = TPropertyValue::ensureInteger($refresh_interval);
		if ($refresh_interval <= 0) {
			throw new TInvalidDataValueException('RefreshInterval must be a positive integer.');
		}
		$this->setViewState(self::REFRESH_INTERVAL, $refresh_interval);
	}

	/**
	 * Get the automatic refresh interval in seconds.
	 *
	 * @return int refresh interval in seconds
	 */
	public function getRefreshInterval(): int
	{
		return $this->getViewState(self::REFRESH_INTERVAL, 60);
	}

	/**
	 * Set compact presentation mode.
	 *
	 * @param mixed $compact compact presentation flag
	 */
	public function setCompact($compact): void
	{
		$compact = TPropertyValue::ensureBoolean($compact);
		$this->setViewState(self::COMPACT, $compact);
	}

	/**
	 * Get compact presentation mode.
	 *
	 * @return bool compact presentation flag
	 */
	public function getCompact(): bool
	{
		return $this->getViewState(self::COMPACT, false);
	}

	/**
	 * Set whether additional details are shown.
	 *
	 * @param mixed $show_details details visibility flag
	 */
	public function setShowDetails($show_details): void
	{
		$show_details = TPropertyValue::ensureBoolean($show_details);
		$this->setViewState(self::SHOW_DETAILS, $show_details);
	}

	/**
	 * Get whether additional details are shown.
	 *
	 * @return bool details visibility flag
	 */
	public function getShowDetails(): bool
	{
		return $this->getViewState(self::SHOW_DETAILS, true);
	}

	/**
	 * Set whether the control header is shown.
	 *
	 * @param mixed $show_header header visibility flag
	 */
	public function setShowHeader($show_header): void
	{
		$show_header = TPropertyValue::ensureBoolean($show_header);
		$this->setViewState(self::SHOW_HEADER, $show_header);
	}

	/**
	 * Get whether the control header is shown.
	 *
	 * @return bool header visibility flag
	 */
	public function getShowHeader(): bool
	{
		return $this->getViewState(self::SHOW_HEADER, true);
	}

	/**
	 * Create the instance-specific PRADO data callback.
	 */
	public function createChildControls(): void
	{
		parent::createChildControls();
		$callback = new TCallback();
		$callback->setID('WebDataCallback');
		$callback->attachEventHandler('OnCallback', [$this, 'onWebDataLoad']);
		$active_control = $callback->getActiveControl();
		$active_control->setCausesValidation(false);
		$this->getControls()->add($callback);
		$this->data_callback = $callback;
	}

	/**
	 * Register the client behavior for this control on full page renders.
	 *
	 * @param mixed $param PRADO render event parameter
	 */
	public function onPreRender($param): void
	{
		parent::onPreRender($param);
		$page = $this->getPage();
		if ($page->IsCallback) {
			return;
		}

		$id = $this->getClientID();
		$id_js = Miscellaneous::json_value($id);
		$side = $this->data_callback->getClientSide();
		$side->setOnFailure("oBacularisPortletData.fail($id_js);");
		$side->setOnException("oBacularisPortletData.fail($id_js);");
		$side->setOnComplete("oBacularisPortletData.complete($id_js);");

		$asset_manager = $this->getApplication()->getAssetManager();
		$script_url = $asset_manager->publishFilePath(__DIR__ . '/../JavaScript/data-template.js');
		$client_script = $page->getClientScript();
		$client_script->registerScriptFile('bacularis-portlet-data', $script_url);

		$config = [
			'id' => $id,
			'autoLoad' => $this->getAutoLoad(),
			'autoRefresh' => $this->getAutoRefresh(),
			'interval' => $this->getRefreshInterval(),
			'errorText' => Prado::localize('Error while loading data.')
		];
		$config_js = Miscellaneous::json_value($config);
		$callback_js = $this->data_callback->getActiveControl()->getJavascript();
		$script = "jQuery(function() { oBacularisPortletData.attach($config_js, function() { const callback = $callback_js; callback.dispatch(); }); });";
		$client_script->registerEndScript('bacularis-portlet-data-' . $id, $script);
	}

	/**
	 * Dispatch a data callback to the concrete portlet.
	 *
	 * @param TCallback $sender callback control
	 * @param TCallbackEventParameter $param callback event parameter
	 */
	public function onWebDataLoad(TCallback $sender, TCallbackEventParameter $param): void
	{
		$this->loadData();
	}

	/**
	 * Report a data error through this control's configured error handler.
	 *
	 * @param string $message error message
	 */
	protected function showDataError(string $message): void
	{
		$id = $this->getClientID();
		$client = $this->getPage()->getCallbackClient();
		$client->callClientFunction('oBacularisPortletData.error', [$id, $message]);
	}

	/**
	 * Load only the data needed by this concrete portlet.
	 */
	abstract protected function loadData(): void;
}
