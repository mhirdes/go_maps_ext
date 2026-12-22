<?php

namespace Clickstorm\GoMapsExt\Evaluation;

class Double6Evaluator
{
    public function returnFieldJS(): string
    {
        return 'return parseFloat(String(value).trim().replace(/^([+-]?\d+),(\d+)$/, "$1.$2")).toFixed(6);';
    }

    public function evaluateFieldValue(string $value, string $is_in, bool &$set): string
    {
        $value = preg_replace('/^([+-]?\d+),(\d+)$/', '$1.$2', trim($value));
        return sprintf('%01.6F', $value);
    }
}
