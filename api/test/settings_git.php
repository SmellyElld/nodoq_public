<?php
// Change filename to settings.php in prod
class Settings {
    const DB_USER = '';
    const DB_PWD = '';
    const DSN = "mysql:dbname=;host=";

    //The api's parent directory
    //if the api is in root set to empty string
    CONST API_ROOT = 'api';

    //cors
    CONST CORS_ALLOWED_ORIGINS = [
        '',
    ];
    CONST CORS_ALLOW_CREDENTIALS = true;
    CONST CORS_ALLOWED_METHODS = [
        'GET',
        'POST',
        'PUT',
        'DELETE',
        'OPTIONS'
    ];
    CONST CORS_ALLOWED_HEADERS = [
        'Content-Type',
        'Authorization',
    ];

    //JWT
    CONST JWT_ACCESS_EXPERATION_TIME = 300; //5 min
    CONST JWT_REFRESH_EXPERATION_TIME = 2592000; //30 days
    CONST JWT_REFRESH_EXPERATION_TIME_KIOSK = 31557600; //1 year
    CONST JWT_ISSUER = '';

    //Password
    CONST ALGORITHM = PASSWORD_DEFAULT;

    CONST ROLES = [
        1 =>
        'kiosk',
        'user',
        'administrator',
    ];

    //Test settings
    //Does not send response
    CONST IS_TEST = true;
}
?>