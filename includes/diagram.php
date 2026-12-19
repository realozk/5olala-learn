<!-- The labels repeat the first test in a visual form. -->
<figure aria-label="<?= e($name) ?>(<?= $a ?>, <?= $b ?>) returns <?= $result ?>">
    <svg viewBox="0 0 420 148" aria-hidden="true">
        <path class="wire" d="M78 43h22c28 0 18 31 46 31h13M78 105h22c28 0 18-31 46-31M277 74h62m-7-6 7 6-7 6"/>
        <rect x="26" y="22" width="52" height="42" rx="7"/>
        <rect x="26" y="84" width="52" height="42" rx="7"/>
        <rect class="function" x="155" y="45" width="122" height="58" rx="8"/>
        <rect x="345" y="53" width="52" height="42" rx="7"/>
        <text x="52" y="49"><?= $a ?></text>
        <text x="52" y="111"><?= $b ?></text>
        <text class="name" x="216" y="80"><?= e($name) ?>()</text>
        <text x="371" y="80"><?= $result ?></text>
    </svg>
</figure>
