<?php
declare(strict_types = 1);

/**
 * Creates a path object used to route
 * @param string $path Path to reach the function, ex: /login/:id
 * @param string $file The file name including file type, ex: example.php. File must be pressent in the endpoints map!
 * @param string $function The function to call in the provided file
 * @param int|bool $permissions if permissions are needed to access path
 */
function path(string $path, string $file, string $function, int|bool $permissions = false): stdClass {
    $route = new stdClass();
    $route -> path = $path;
    $route -> file = $file;
    $route -> function = $function;
    $route -> permissions = $permissions;
    return $route;
}

//Write available paths here
$routes = [
    //Auth paths
    path('/login', 'users_auth.php', 'login'),
    path('/login/kiosk', 'users_auth.php', 'loginKiosk', Constant::ADMINISTRATOR),
    path('/logout', 'users_auth.php', 'logout', Constant::KIOSK),
    path('/refresh', 'users_auth.php', 'refreshToken'),

    //Users
    path('/users', 'users.php', 'users', Constant::USER),
    path('/users/:id', 'users.php', 'usersId', Constant::USER),
    //path('/users/:id/disable', 'users.php', 'disable', Constant::ADMINISTRATOR),
    //path('/users/:id/enable', 'users.php', 'enable', Constant::ADMINISTRATOR),

    //Resources
    path('/resources', 'resources.php', 'resources', Constant::KIOSK),
    path('/resources/:id', 'resources.php', 'resourcesId', Constant::USER),

    //Bookings
    path('/bookings', 'bookings.php', 'bookings', Constant::KIOSK),
    path('/bookings/:id', 'bookings.php', 'bookingsId', Constant::KIOSK),
];
?>