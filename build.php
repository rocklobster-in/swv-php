<?php

require __DIR__ . "/src/vocabulary.php";

$vocabulary = array(
	'version' => \RockLobsterInc\Swv\VERSION,
);

$contents = json_encode( $vocabulary, JSON_PRETTY_PRINT ) . "\n";

file_put_contents(
	__DIR__ . '/vocabulary.json',
	$contents
);

echo $contents;
