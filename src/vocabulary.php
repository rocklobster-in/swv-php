<?php

namespace RockLobsterInc\Swv;

final class Vocabulary
{
    const VERSION = "SWV Core 2026-09-20";

    const RULES = [
        "all" => "\RockLobsterInc\Swv\Rules\AllRule",
        "any" => "\RockLobsterInc\Swv\Rules\AnyRule",
        "date" => "\RockLobsterInc\Swv\Rules\DateRule",
        "dayofweek" => "\RockLobsterInc\Swv\Rules\DayofweekRule",
        "email" => "\RockLobsterInc\Swv\Rules\EmailRule",
        "enum" => "\RockLobsterInc\Swv\Rules\EnumRule",
        "file" => "\RockLobsterInc\Swv\Rules\FileRule",
        "maxdate" => "\RockLobsterInc\Swv\Rules\MaxDateRule",
        "maxfilesize" => "\RockLobsterInc\Swv\Rules\MaxFilesizeRule",
        "maxitems" => "\RockLobsterInc\Swv\Rules\MaxItemsRule",
        "maxlength" => "\RockLobsterInc\Swv\Rules\MaxLengthRule",
        "maxnumber" => "\RockLobsterInc\Swv\Rules\MaxNumberRule",
        "mindate" => "\RockLobsterInc\Swv\Rules\MinDateRule",
        "minfilesize" => "\RockLobsterInc\Swv\Rules\MinFilesizeRule",
        "minitems" => "\RockLobsterInc\Swv\Rules\MinItemsRule",
        "minlength" => "\RockLobsterInc\Swv\Rules\MinLengthRule",
        "minnumber" => "\RockLobsterInc\Swv\Rules\MinNumberRule",
        "number" => "\RockLobsterInc\Swv\Rules\NumberRule",
        "required" => "\RockLobsterInc\Swv\Rules\RequiredRule",
        "requiredfile" => "\RockLobsterInc\Swv\Rules\RequiredFileRule",
        "stepnumber" => "\RockLobsterInc\Swv\Rules\StepNumberRule",
        "tel" => "\RockLobsterInc\Swv\Rules\TelRule",
        "time" => "\RockLobsterInc\Swv\Rules\TimeRule",
        "url" => "\RockLobsterInc\Swv\Rules\UrlRule",
    ];

    public static function getMetaSchema()
    {
        return [
            '$schema' => "https://json-schema.org/draft/2020-12/schema",
            "title" => self::VERSION,
            "description" => "SWV Core meta-schema",
            "type" => "object",
            "properties" => [
                "version" => [
                    "type" => "string",
                ],
                "locale" => [
                    "type" => "string",
                ],
                "rules" => [
                    "type" => "array",
                    "items" => [
                        "type" => "object",
                        "properties" => [
                            "rule" => [
                                "type" => "string",
                                "enum" => array_keys(self::RULES),
                            ],
                            "field" => [
                                "type" => "string",
                                "pattern" => '^[A-Za-z][-A-Za-z0-9_:]*$',
                            ],
                            "error" => [
                                "type" => "string",
                            ],
                            "accept" => [
                                "type" => "array",
                                "items" => [
                                    "type" => "string",
                                ],
                            ],
                            "base" => [
                                "type" => ["number", "string"],
                            ],
                            "interval" => [
                                "type" => "number",
                                "minimum" => 0,
                            ],
                            "threshold" => [
                                "type" => ["number", "string"],
                            ],
                        ],
                        "required" => ["rule"],
                    ],
                ],
            ],
        ];
    }

    public static function toJson(): string
    {
        $rules = [];

        foreach (self::RULES as $rule => $class) {
            $rules[$rule] = $class::DESCRIPTION;
        }

        return json_encode(
            [
                "version" => self::VERSION,
                "rules" => $rules,
            ],
            JSON_PRETTY_PRINT,
        );
    }

    public static function toMarkdown(): string
    {
        $output = "# Vocabulary\n\n";

        $output .= "## Version\n\n" . self::VERSION . "\n\n";

        $output .= "## Rules\n\n";

        foreach (self::RULES as $rule => $class) {
            $output .= "### " . $rule . "\n\n";
            $output .= $class::DESCRIPTION . "\n\n";
        }

        $output .= "# Meta schema\n\n";

        $output .= "```\n";

        $output .= json_encode(self::getMetaSchema(), JSON_PRETTY_PRINT);

        $output .= "\n```";

        return trim($output);
    }
}
