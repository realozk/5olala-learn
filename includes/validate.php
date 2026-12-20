<?php
// Server-side validation (CONTRACT section 8). It reads the same rules file
// as validate.js in the browser, so both show exactly the same messages.
// The browser check is only a convenience; this one is the one we trust.

// The rule table from public/js/rules.json, read once per request.
function validation_rules(): array
{
    static $rules = null;
    if ($rules === null) {
        $json = file_get_contents(__DIR__ . '/../public/js/rules.json');
        $rules = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }
    return $rules;
}

// $fields maps input names to rule names, e.g. ['password' => 'password_new'].
// Returns [$clean, $errors]: the cleaned values, and a message per bad field.
function validate(array $input, array $fields): array
{
    $rules = validation_rules();
    $clean = [];
    $errors = [];

    foreach ($fields as $name => $ruleName) {
        $rule = $rules[$ruleName] ?? throw new InvalidArgumentException("Unknown validation rule: $ruleName");
        $value = validation_value($input, $name, $rule);

        if (validation_passes($value, $rule, $input, $fields)) {
            $clean[$name] = $value;
        } elseif (array_key_exists('fallback', $rule)) {
            $clean[$name] = $rule['fallback']; // filters: an invalid value is ignored
        } else {
            $clean[$name] = $value;
            $errors[$name] = $rule['message'];
        }
    }
    return [$clean, $errors];
}

// One field's value as a string. Arrays (name[]=...) become ''. Passwords are
// not trimmed, because a space can be part of a password.
function validation_value(array $input, string $name, array $rule): string
{
    $value = $input[$name] ?? '';
    if (!is_string($value)) {
        return '';
    }
    return ($rule['trim'] ?? true) ? trim($value) : $value;
}

function validation_passes(string $value, array $rule, array $input, array $fields): bool
{
    if ($value === '') {
        return !($rule['required'] ?? false); // empty is fine only for optional fields
    }
    // mb_strlen counts characters, not bytes, so "é" or Arabic letters count once.
    $length = mb_strlen($value);
    if (isset($rule['min']) && $length < $rule['min']) {
        return false;
    }
    if (isset($rule['max']) && $length > $rule['max']) {
        return false;
    }
    if (isset($rule['pattern']) && preg_match('/' . $rule['pattern'] . '/u', $value) !== 1) {
        return false;
    }
    foreach ($rule['patterns'] ?? [] as $pattern) {
        if (preg_match('/' . $pattern . '/u', $value) !== 1) {
            return false;
        }
    }
    if (($rule['type'] ?? '') === 'email' && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
        return false;
    }
    if (isset($rule['oneOf']) && !in_array($value, $rule['oneOf'], true)) {
        return false;
    }
    if (isset($rule['matches'])) {
        // "matches": "password_new" means: equal to the field checked with that rule.
        $otherName = array_search($rule['matches'], $fields, true);
        $otherRule = validation_rules()[$rule['matches']];
        $otherValue = $otherName === false ? '' : validation_value($input, $otherName, $otherRule);
        if ($value !== $otherValue) {
            return false;
        }
    }
    return true;
}
