
<?php
// SDC310L Week 4 - Cart Action

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: catalog.php");
    exit;
}

require_once __DIR__ . "/controller.php";

header("Location: catalog.php");
exit;
