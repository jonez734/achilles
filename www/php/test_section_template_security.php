<?php

declare(strict_types=1);

define('SECTIONTEMPLATEDIR', __DIR__ . '/../skin/tmpl/sections/');
require_once(__DIR__ . '/section_templates.php');

$passed = 0;
$failed = 0;

function check_section_template(bool $condition, string $name): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "  PASS: {$name}\n";
    } else {
        $failed++;
        echo "  FAIL: {$name}\n";
    }
}

echo "=== Achilles section-template input tests ===\n";

$valid = '100-what-is-msg-dsg';
check_section_template(
    achilles_resolve_section_template($valid) === 'sections/' . $valid . '.tmpl',
    'known section slug resolves to its canonical resource'
);
check_section_template(
    achilles_resolve_section_template('sections/' . $valid . '.tmpl') === 'sections/' . $valid . '.tmpl',
    'known canonical resource form resolves'
);

foreach ([
    'eval:{$smarty.version}',
    'string:{$smarty.version}',
    'file:/etc/passwd',
    '../index.tmpl',
    'sections/../../index.tmpl',
    'missing-section',
    '',
] as $untrusted) {
    check_section_template(
        achilles_resolve_section_template($untrusted) === null,
        'rejects unapproved selector: ' . $untrusted
    );
}

check_section_template(
    achilles_resolve_section_template(['100-what-is-msg-dsg']) === null,
    'rejects array-shaped selector'
);
check_section_template(
    achilles_resolve_section_template(str_repeat('a', 161)) === null,
    'rejects oversized selector'
);

echo "Passed: {$passed}\nFailed: {$failed}\n";
exit($failed === 0 ? 0 : 1);

?>
