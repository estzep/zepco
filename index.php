<?php
require_once __DIR__ . '/src/data/team.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$teamMember = team_member_from_path($path);

if (!in_array($path, ['/', '/team/'], true) && $teamMember === null) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="es">
    <?php require("src/components/Head/component.php");?>
    <body>
        <?php require("app.php");?>
    </body>
</html>
