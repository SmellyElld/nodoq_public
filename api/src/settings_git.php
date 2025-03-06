<?php
// Change filename to settings.php in prod
class Settings {
    const DB_USER = '';
    const DB_PWD = '';
    const DSN = "mysql:dbname=;host=";

    //The api's parent directory
    //if the api is in root set empty string
    CONST API_ROOT = '';

    //cors
    CONST ALLOW_CORS = false;

    //JWT
    CONST JWT_ACCESS_EXPERATION_TIME = 300; //5 min
    CONST JWT_REFRESH_EXPERATION_TIME = 2592000; //30 days
    CONST JWT_ISSUER = '';

    //Password
    CONST ALGORITHM = PASSWORD_DEFAULT;

    //Roles
    CONST ROLES = [
        1 =>
        'kiosk',
        'user',
        'administrator',
    ];
}
?>