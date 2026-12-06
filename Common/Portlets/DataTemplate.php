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

use Prado\Exceptions\TInvalidDataValueException;
use Prado\TPropertyValue;

/**
 * Base control for data portlets.
 *
 * @author Marcin Haba <marcin.haba@bacula.pl>
 * @category Control
 */
abstract class DataTemplate extends PortletTemplate
{
	private const MAX_ITEMS = 'MaxItems';
	private const AUTO_LOAD = 'AutoLoad';

	/**
	 * Set the maximum number of returned items. Zero means no limit.
	 *
	 * @param mixed $max_items maximum number of returned items
	 */
	public function setMaxItems($max_items): void
	{
		$max_items = TPropertyValue::ensureInteger($max_items);
		if ($max_items < 0) {
			throw new TInvalidDataValueException('MaxItems must be non-negative.');
		}
		$this->setViewState(self::MAX_ITEMS, $max_items);
	}

	/**
	 * Get the maximum number of returned items.
	 *
	 * @return int maximum number of returned items
	 */
	public function getMaxItems(): int
	{
		return $this->getViewState(self::MAX_ITEMS, 0);
	}

	/**
	 * Set whether the control loads data automatically.
	 *
	 * @param mixed $auto_load automatic loading flag
	 */
	public function setAutoLoad($auto_load): void
	{
		$auto_load = TPropertyValue::ensureBoolean($auto_load);
		$this->setViewState(self::AUTO_LOAD, $auto_load);
	}

	/**
	 * Get the automatic loading flag.
	 *
	 * @return bool automatic loading flag
	 */
	public function getAutoLoad(): bool
	{
		return $this->getViewState(self::AUTO_LOAD, false);
	}
}
