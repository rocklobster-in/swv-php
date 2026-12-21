<?php

require __DIR__ . "/../vendor/autoload.php";

use RockLobsterInc\Swv\Vocabulary;

(function () {
    $output = "# Vocabulary\n\n";

    $output .= "## Version\n\n" . Vocabulary::VERSION . "\n\n";

    $output .= "## Rules\n\n";

    foreach (Vocabulary::RULES as $rule => $class) {
        $output .= "### " . $rule . "\n\n";
        $output .= $class::DESCRIPTION . "\n\n";
    }

    echo trim($output);
})();

echo "\n";
