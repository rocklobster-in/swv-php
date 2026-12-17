<?php

require __DIR__ . "/src/vocabulary.php";

use function RockLobsterInc\Swv\{vocabulary_json};

echo vocabulary_json() . "\n";
