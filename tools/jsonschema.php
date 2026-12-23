<?php

require __DIR__ . "/../vendor/autoload.php";

use RockLobsterInc\Swv\Vocabulary;

$schema = Vocabulary::getMetaSchema();

echo json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
echo "\n";
