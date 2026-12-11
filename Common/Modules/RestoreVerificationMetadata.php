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

/**
 * Comment metadata for a Restore Verification execution.
 *
 * @author Marcin Haba <marcin.haba@bacula.pl>
 * @category Module
 */
class RestoreVerificationMetadata
{
	public const METHOD_RULES = 'R';
	public const METHOD_VERIFY = 'V';
	public const SCOPE_ENTIRE = 'E';
	public const SCOPE_PATHS = 'P';
	public const SCOPE_RANDOM = 'R';
	public const SCOPE_SINGLE = 'S';
	public const SCOPE_UNKNOWN = 'U';

	/**
	 * Build a comment accepted by the existing Bconsole comment validation.
	 *
	 * @param int $source_jobid selected backup JobId
	 * @param string $source_name selected backup job name
	 * @param string $test_name restore test name
	 * @param string $method verification method code
	 * @param string $scope configured scope code, or U if its meaning is uncertain
	 * @return null|string comment or null if it cannot be represented safely
	 */
	public static function build(int $source_jobid, string $source_name, string $test_name, string $method, string $scope): ?string
	{
		$misc = new Miscellaneous();
		if ($source_jobid <= 0 || !in_array($method, [self::METHOD_RULES, self::METHOD_VERIFY], true) ||
			!in_array($scope, [self::SCOPE_ENTIRE, self::SCOPE_PATHS, self::SCOPE_RANDOM, self::SCOPE_SINGLE, self::SCOPE_UNKNOWN], true) ||
			!$misc->isValidName($source_name) || !$misc->isValidName($test_name) ||
			strpos($source_name . ' ', ' JobId: ') !== false || strpos($source_name . ' ', ' Test Name: ') !== false ||
			preg_match('/ JobId: [0-9]+ Test Name: /', $test_name) === 1) {
			return null;
		}
		$comment = "RV1 Method: $method Scope: $scope Test Job: $source_name JobId: $source_jobid Test Name: $test_name";
		return $misc->isValidComment($comment) ? $comment : null;
	}

	/**
	 * Build the original comment when a versioned comment cannot fit.
	 *
	 * @param int $source_jobid selected backup JobId
	 * @param string $source_name selected backup job name
	 * @param string $test_name restore test name
	 * @return null|string safe original comment or null
	 */
	public static function buildLegacy(int $source_jobid, string $source_name, string $test_name): ?string
	{
		$misc = new Miscellaneous();
		if ($source_jobid <= 0 || !$misc->isValidName($source_name) || !$misc->isValidName($test_name) ||
			strpos($source_name . ' ', ' JobId: ') !== false || strpos($source_name . ' ', ' Test Name: ') !== false ||
			preg_match('/ JobId: [0-9]+ Test Name: /', $test_name) === 1) {
			return null;
		}
		$comment = "Test Job: $source_name JobId: $source_jobid Test Name: $test_name";
		return $misc->isValidComment($comment) ? $comment : null;
	}

	/**
	 * Parse a versioned or original Restore Verification comment.
	 *
	 * @param mixed $comment catalog comment
	 * @return null|array normalized metadata or null for malformed/unknown comments
	 */
	public static function parse($comment): ?array
	{
		if (!is_string($comment) || $comment === '' || preg_match('/[\x00-\x1F\x7F]/', $comment) !== 0) {
			return null;
		}
		$misc = new Miscellaneous();
		$version = null;
		$source_name = null;
		$method = null;
		$scope = null;
		if (preg_match('/^RV1 Method: ([RV]) Scope: ([EPRSU]) Test Job: /', $comment, $parts) === 1) {
			$version = 1;
			$method = $parts[1];
			$scope = $parts[2];
			$rest = substr($comment, strlen($parts[0]));
		} elseif (strpos($comment, 'Test Job: ') === 0) {
			$version = 0;
			$rest = substr($comment, strlen('Test Job: '));
		} else {
			return null;
		}
		$separator = strpos($rest, ' JobId: ');
		if ($separator === false) {
			return null;
		}
		$source_name = substr($rest, 0, $separator);
		$rest = substr($rest, $separator + strlen(' JobId: '));
		if (strpos($source_name . ' ', ' Test Name: ') !== false ||
			preg_match('/^([0-9]+) Test Name: (.+)$/D', $rest, $parts) !== 1) {
			return null;
		}
		$jobid = $parts[1];
		$test_name = $parts[2];
		if (preg_match('/ JobId: [0-9]+ Test Name: /', $test_name) === 1) {
			return null;
		}
		$source_jobid = $misc->parseNonNegativeInteger($jobid);
		if ($source_jobid === null || $source_jobid === 0 || (string) $source_jobid !== $jobid ||
			!$misc->isValidName($test_name) ||
			($source_name !== null && (!$misc->isValidName($source_name) ||
				strpos($source_name . ' ', ' JobId: ') !== false || strpos($source_name . ' ', ' Test Name: ') !== false))) {
			return null;
		}
		return [
			'version' => $version,
			'source_jobid' => $source_jobid,
			'source_job_name' => $source_name,
			'test_name' => $test_name,
			'method' => $method,
			'scope' => $scope
		];
	}
}
