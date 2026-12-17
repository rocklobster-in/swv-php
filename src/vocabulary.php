<?php

namespace RockLobsterInc\Swv;

const VERSION = "SWV Core 2026-09-20";

/**
 * Returns JSON-formatted vocabulary.
 */
function vocabulary_json(): string {
	$contents = array(
		'version' => \RockLobsterInc\Swv\VERSION,
	);

	return json_encode( $contents, JSON_PRETTY_PRINT );
}
