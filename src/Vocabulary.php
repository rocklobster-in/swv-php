<?php

namespace RockLobsterInc\Swv;

final class Vocabulary
{
    const VERSION = "2026-09-20";

    const IDENTIFIER =
        "https://raw.githubusercontent.com/rocklobster-in/swv/refs/tags/" .
        self::VERSION .
        "/schema.json";

    const RULES = [
        "all" => "Rules\AllRule",
        "any" => "Rules\AnyRule",
        "date" => "Rules\DateRule",
        "dayofweek" => "Rules\DayofweekRule",
        "email" => "Rules\EmailRule",
        "enum" => "Rules\EnumRule",
        "file" => "Rules\FileRule",
        "maxdate" => "Rules\MaxDateRule",
        "maxfilesize" => "Rules\MaxFilesizeRule",
        "maxitems" => "Rules\MaxItemsRule",
        "maxlength" => "Rules\MaxLengthRule",
        "maxnumber" => "Rules\MaxNumberRule",
        "mindate" => "Rules\MinDateRule",
        "minfilesize" => "Rules\MinFilesizeRule",
        "minitems" => "Rules\MinItemsRule",
        "minlength" => "Rules\MinLengthRule",
        "minnumber" => "Rules\MinNumberRule",
        "number" => "Rules\NumberRule",
        "required" => "Rules\RequiredRule",
        "requiredfile" => "Rules\RequiredFileRule",
        "stepnumber" => "Rules\StepNumberRule",
        "tel" => "Rules\TelRule",
        "time" => "Rules\TimeRule",
        "url" => "Rules\UrlRule",
    ];

    public static function getMetaSchema(): array
    {
        return [
            '$id' => self::IDENTIFIER,
            '$schema' => "https://json-schema.org/draft/2020-12/schema",
            "title" => sprintf("SWV Core %s", self::VERSION),
            "type" => "object",
            "properties" => [
                "version" => [
                    "type" => "string",
                ],
                "locale" => [
                    "type" => "string",
                ],
                "rules" => [
                    '$dynamicRef' => "#rules",
                ],
            ],
            '$defs' => [
                "rules" => [
                    '$dynamicAnchor' => "rules",
                    "type" => "array",
                    "items" => [
                        "type" => "object",
                        "required" => ["rule"],
                        "properties" => [
                            "rule" => [
                                "type" => "string",
                                "enum" => array_keys(self::RULES),
                            ],
                            "rules" => [
                                '$dynamicRef' => "#rules",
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
                                    "type" => ["number", "string"],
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
                    ],
                ],
            ],
        ];
    }
}
