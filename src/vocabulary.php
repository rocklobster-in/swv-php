<?php

namespace RockLobsterInc\Swv;

final class Vocabulary {
	const VERSION = "SWV Core 2026-09-20";

	const RULES = [

	];

	public static function toJson(): string {
		return json_encode( [
			'version' => self::VERSION,
			'rules' => self::RULES,
		], JSON_PRETTY_PRINT );
	}
}
