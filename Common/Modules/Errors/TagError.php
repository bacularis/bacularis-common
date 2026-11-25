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

namespace Bacularis\Common\Modules\Errors;

/**
 * Native Bacula tag error class.
 *
 * @author Marcin Haba <marcin.haba@bacula.pl>
 * @category Errors
 */
class TagError extends GenericError
{
	public const ERROR_INVALID_TAG = 190;
	public const ERROR_RESOURCE_DOES_NOT_EXIST = 191;

	public const MSG_ERROR_INVALID_TAG = 'Invalid tag.';
	public const MSG_ERROR_RESOURCE_DOES_NOT_EXIST = 'Resource does not exist.';
}
