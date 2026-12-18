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

namespace Bacularis\Common\Modules;

use Prado\Prado;

/**
 * Translation values for JavaScript in PRADO templates.
 *
 * @author Marcin Haba <marcin.haba@bacula.pl>
 * @category Tool
 */
class BTranslate
{
	/**
	 * Localize text and return it as a complete JSON literal for JavaScript.
	 *
	 * @param string $text text to localize
	 * @param array $parameters translation parameters
	 * @param null|string $catalog translation catalog name
	 * @return string JSON encoded literal
	 */
	public static function js(string $text, array $parameters = [], ?string $catalog = null): string
	{
		$localized = Prado::localize($text, $parameters, $catalog, 'UTF-8');
		return Miscellaneous::json_value($localized);
	}
}

// Register a short class name for PRADO templates.
class_alias(BTranslate::class, 'BTranslate');
