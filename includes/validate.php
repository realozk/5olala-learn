<?php
// STUB until Step 2: the real version reads public/js/rules.json.
// For now it only trims the fields and reports no errors, so pages can
// already call validate() with the final signature.
function validate(array $input, array $fields): array
{
    $clean = [];
    foreach ($fields as $name => $rule) {
        $value = $input[$name] ?? '';
        $clean[$name] = is_string($value) ? trim($value) : '';
    }
    return [$clean, []];
}
