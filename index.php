
<?php
<<<<<<< HEAD
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

=======
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

session_start();

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
>>>>>>> origin/main

$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
<<<<<<< HEAD
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",

    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "admin/index" => __DIR__ . "/module/admin/index.php"
];

$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah"
];


if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
=======
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php"
];

$routeKey = $module . "/" . $page;
>>>>>>> origin/main

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>
