<?php
require_once __DIR__ . '/src/lib/services.php';
if (!is_known_page(request_path())) {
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
