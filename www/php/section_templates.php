<?php

/**
 * Return the map of accepted section identifiers to Smarty resources.
 *
 * The only resources exposed here are regular .tmpl files directly inside
 * SECTIONTEMPLATEDIR. The map intentionally does not pass caller input
 * through as a Smarty resource (for example eval:, string:, or file:).
 */
function achilles_section_template_map($directory = null): array
{
    if ($directory === null) {
        $directory = defined('SECTIONTEMPLATEDIR') ? SECTIONTEMPLATEDIR : null;
    }

    if (!is_string($directory) || $directory === '') {
        return [];
    }

    $root = realpath($directory);
    if ($root === false || !is_dir($root)) {
        return [];
    }

    $map = [];
    $files = glob($root . DIRECTORY_SEPARATOR . '*.tmpl') ?: [];
    foreach ($files as $file) {
        $realFile = realpath($file);
        if ($realFile === false || dirname($realFile) !== $root || !is_file($realFile)) {
            continue;
        }

        $name = basename($realFile, '.tmpl');
        if (preg_match('/\A[a-zA-Z0-9_-]{1,128}\z/', $name) !== 1) {
            continue;
        }

        $resource = 'sections/' . $name . '.tmpl';
        $map[$name] = $resource;
        // Preserve the conventional relative resource form while still
        // requiring an exact match to an on-disk section template.
        $map[$resource] = $resource;
    }

    return $map;
}

/** Resolve a caller-supplied section value to a trusted Smarty resource. */
function achilles_resolve_section_template($candidate, $directory = null): ?string
{
    if (!is_string($candidate) || $candidate === '' || strlen($candidate) > 160) {
        return null;
    }

    $map = achilles_section_template_map($directory);
    return $map[$candidate] ?? null;
}

?>
