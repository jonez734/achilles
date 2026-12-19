<?php
require_once("config.php");
require_once("zoid6.php");
require_once("engine.php");
require_once("section_templates.php");

header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo 'Method Not Allowed.';
    exit;
}

$name = $_GET['name'] ?? null;
$templatePath = achilles_resolve_section_template($name);

if ($templatePath === null) {
    http_response_code(404);
    echo "Section content not found.";
    exit;
}

try {
    $smarty = \bbsengine6\getsmarty();
    if (!$smarty->templateExists($templatePath)) {
        http_response_code(404);
        echo "Section content not found.";
        exit;
    }

    // Fetch first so a template error cannot leave partial HTML in the body.
    echo $smarty->fetch($templatePath);
} catch (\Throwable $e) {
    \bbsengine6\util\logentry('section.php: section rendering failed (' . get_class($e) . ')');
    http_response_code(500);
    echo "Unable to load section content.";
}
?>
