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
 * Base control for web portlets analyzing Bacula jobs.
 * MaxAge uses each job's StartTime as its age reference.
 *
 * @author Marcin Haba <marcin.haba@bacula.pl>
 * @category Control
 */
abstract class WebDataJobTemplate extends WebDataTemplate
{
	private const MAX_AGE = 'MaxAge';

	/**
	 * Set the maximum age of analyzed jobs in seconds, based on StartTime.
	 *
	 * @param mixed $max_age maximum age in seconds; zero means no limit
	 */
	public function setMaxAge($max_age): void
	{
		$max_age = TPropertyValue::ensureInteger($max_age);
		if ($max_age < 0) {
			throw new TInvalidDataValueException('MaxAge must be non-negative.');
		}
		$this->setViewState(self::MAX_AGE, $max_age);
	}

	/**
	 * Get the maximum age of analyzed jobs in seconds, based on StartTime.
	 *
	 * @return int maximum age in seconds; zero means no limit
	 */
	public function getMaxAge(): int
	{
		return $this->getViewState(self::MAX_AGE, 0);
	}
}
