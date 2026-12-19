<?php
// Visual diagram of the first test case for code lessons.
// Draws 1 to 3 simple numeric inputs; hides itself for anything else
// (for example strings, arrays or functions with 0 or 4+ parameters).
$firstTest = $lessonData['tests'][0] ?? null;
if ($firstTest === null) {
    return;
}

$args = $firstTest['args'] ?? [];
$expect = $firstTest['expect'] ?? null;
$argCount = count($args);

$isSimpleNumber = static function (mixed $value): bool {
    return (is_int($value) || is_float($value)) && strlen((string) $value) <= 6;
};

if ($argCount < 1 || $argCount > 3 || !$isSimpleNumber($expect)) {
    return;
}
foreach ($args as $arg) {
    if (!$isSimpleNumber($arg)) {
        return;
    }
}

$fnName = $lessonData['function'];
$argLabel = implode(', ', array_map(static fn (mixed $v): string => (string) $v, $args));

// Vertical layout for 1, 2 or 3 input boxes.
$layouts = [
    1 => ['height' => 148, 'mid' => 74, 'ys' => [74]],
    2 => ['height' => 148, 'mid' => 74, 'ys' => [43, 105]],
    3 => ['height' => 186, 'mid' => 93, 'ys' => [35, 93, 151]],
];
$layout = $layouts[$argCount];
$height = $layout['height'];
$mid = $layout['mid'];
$inputYs = $layout['ys'];
?>
<figure aria-label="<?= e($fnName) ?>(<?= e($argLabel) ?>) returns <?= e($expect) ?>">
    <svg viewBox="0 0 420 <?= e($height) ?>" aria-hidden="true">
        <?php foreach ($inputYs as $cy): ?>
            <?php if ($cy === $mid): ?>
                <path class="wire" d="M78 <?= e($cy) ?>h77"/>
            <?php else: ?>
                <?php $dy = $mid - $cy; ?>
                <path class="wire" d="M78 <?= e($cy) ?>h22c28 0 18 <?= e($dy) ?> 46 <?= e($dy) ?>h9"/>
            <?php endif; ?>
        <?php endforeach; ?>
        <path class="wire" d="M277 <?= e($mid) ?>h62m-7-6 7 6-7 6"/>

        <?php foreach ($args as $index => $arg): ?>
            <?php $cy = $inputYs[$index]; ?>
            <rect x="26" y="<?= e($cy - 21) ?>" width="52" height="42" rx="7"/>
            <text x="52" y="<?= e($cy + 6) ?>"><?= e($arg) ?></text>
        <?php endforeach; ?>

        <rect class="function" x="155" y="<?= e($mid - 29) ?>" width="122" height="58" rx="8"/>
        <text class="name" x="216" y="<?= e($mid + 6) ?>"><?= e($fnName) ?>()</text>

        <rect x="345" y="<?= e($mid - 21) ?>" width="52" height="42" rx="7"/>
        <text x="371" y="<?= e($mid + 6) ?>"><?= e($expect) ?></text>
    </svg>
</figure>
