<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if (!defined('WHMCS')) {
    define('WHMCS', true);
}

require __DIR__ . '/whmcs_ascii_transliteration.php';

// A right-to-left mark on its own becomes empty after normalisation.
$rightToLeftMark = "\u{200F}";
$cases = [
    'Null returns an empty string' => [null, ''],
    'An empty string stays empty' => ['', ''],
    'Printable ASCII keeps its spaces and punctuation' => ["  O'Connor-Smith  ", "  O'Connor-Smith  "],
    'An empty conversion result returns the original input' => [$rightToLeftMark, $rightToLeftMark],
];

$failed = 0;
foreach ($cases as $description => [$input, $expected]) {
    $actual = hook_transliterate($input);
    if ($actual === $expected) {
        continue;
    }

    $failed++;
    fprintf(STDERR, "%s: expected %s, got %s\n", $description, json_encode($expected), json_encode($actual));
}

printf("%d/%d hook behaviour checks passed.\n", count($cases) - $failed, count($cases));
exit($failed === 0 ? 0 : 1);
