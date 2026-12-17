<?php

namespace RockLobsterInc\Swv;

final class Vocabulary {
	const VERSION = "SWV Core 2026-09-20";

	const RULES = [
		'all' => \RockLobsterInc\Swv\Rules\AllRule::DESCRIPTION,
		'any' => \RockLobsterInc\Swv\Rules\AnyRule::DESCRIPTION,
		'date' => \RockLobsterInc\Swv\Rules\DateRule::DESCRIPTION,
		'dayofweek' => \RockLobsterInc\Swv\Rules\DayofweekRule::DESCRIPTION,
		'email' => \RockLobsterInc\Swv\Rules\EmailRule::DESCRIPTION,
		'enum' => \RockLobsterInc\Swv\Rules\EnumRule::DESCRIPTION,
		'file' => \RockLobsterInc\Swv\Rules\FileRule::DESCRIPTION,
		'maxdate' => \RockLobsterInc\Swv\Rules\MaxDateRule::DESCRIPTION,
		'maxfilesize' => \RockLobsterInc\Swv\Rules\MaxFilesizeRule::DESCRIPTION,
		'maxitems' => \RockLobsterInc\Swv\Rules\MaxItemsRule::DESCRIPTION,
		'maxlength' => \RockLobsterInc\Swv\Rules\MaxLengthRule::DESCRIPTION,
		'maxnumber' => \RockLobsterInc\Swv\Rules\MaxNumberRule::DESCRIPTION,
		'mindate' => \RockLobsterInc\Swv\Rules\MinDateRule::DESCRIPTION,
		'minfilesize' => \RockLobsterInc\Swv\Rules\MinFilesizeRule::DESCRIPTION,
		'minitems' => \RockLobsterInc\Swv\Rules\MinItemsRule::DESCRIPTION,
		'minlength' => \RockLobsterInc\Swv\Rules\MinLengthRule::DESCRIPTION,
		'minnumber' => \RockLobsterInc\Swv\Rules\MinNumberRule::DESCRIPTION,
		'number' => \RockLobsterInc\Swv\Rules\NumberRule::DESCRIPTION,
		'required' => \RockLobsterInc\Swv\Rules\RequiredRule::DESCRIPTION,
		'requiredfile' => \RockLobsterInc\Swv\Rules\RequiredFileRule::DESCRIPTION,
		'stepnumber' => \RockLobsterInc\Swv\Rules\StepNumberRule::DESCRIPTION,
		'tel' => \RockLobsterInc\Swv\Rules\TelRule::DESCRIPTION,
		'time' => \RockLobsterInc\Swv\Rules\TimeRule::DESCRIPTION,
		'url' => \RockLobsterInc\Swv\Rules\UrlRule::DESCRIPTION,
	];

	public static function toJson(): string {
		return json_encode( [
			'version' => self::VERSION,
			'rules' => self::RULES,
		], JSON_PRETTY_PRINT );
	}

	public static function toMarkdown(): string {
		$output = "# Vocabulary\n\n";

		$output .= "## Version\n\n" . self::VERSION . "\n\n";

		$output .= "## Rules\n\n";

		foreach ( self::RULES as $rule => $description ) {
			$output .= "### " . $rule . "\n\n";
			$output .= $description . "\n\n";
		}

		return trim( $output );
	}
}
