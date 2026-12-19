<?php

require_once("PEAR.php");

require_once("config.php");
require_once("zoid6.php");
require_once("engine.php");
require_once("session.php");
require_once("section_templates.php");

function getsection(string $sectiontemplate): array
{
    $tmpl = \bbsengine6\getsmarty();
    return ["fragment" => $tmpl->fetch($sectiontemplate)];
}

\bbsengine6\session\start();

function bed_json_response(int $status, array $payload): void
{
    http_response_code($status);
    try {
        echo json_encode(
            $payload,
            JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
    } catch (\Throwable $e) {
        http_response_code(500);
        echo '{"error":"Internal Server Error"}';
    }
    exit;
}

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET')
{
    header('Allow: GET');
    bed_json_response(405, ['error' => 'Method Not Allowed']);
}

$section = $_GET['section'] ?? null;
$sectionTemplate = achilles_resolve_section_template($section);
if ($sectionTemplate === null)
{
    bed_json_response(404, ['error' => 'Section content not found.']);
}

try {
    bed_json_response(200, getsection($sectionTemplate));
} catch (\Throwable $e) {
    \bbsengine6\util\logentry('bed.php: section rendering failed (' . get_class($e) . ')');
    bed_json_response(500, ['error' => 'Unable to load section content.']);
}
?>
