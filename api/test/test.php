<?php
declare (strict_types = 1);

$sourcePath = '../src/';
include_once $sourcePath . 'settings.php';
include_once $sourcePath . 'constants.php';
include_once $sourcePath . 'response.php';
include_once $sourcePath . 'request.php';
include_once $sourcePath . 'validator.php';
include_once $sourcePath . 'functions.php';
include_once $sourcePath . 'db.php';
include_once $sourcePath . 'endpoints/bookings.php';
include_once $sourcePath . 'endpoints/resources.php';
include_once $sourcePath . 'endpoints/users.php';
include_once $sourcePath . 'endpoints/users_auth.php';



class Test {
    private DB $db;
    private array $tests = [];

    function __construct() {
        $this -> db = new DB();
    }

    function __destruct() {
    }

    /*function addTest(callable $testFunc, $method, $data, $expStatus, $expBody = null) {
        $this -> db -> db -> beginTransaction();
        


        try {
            $testFunc($args);
        }
        $this -> db -> db -> rollBack();
    }*/
}

include_once './test_bookings.php';
include_once './test_users.php';
include_once './test_resources.php';
include_once './test_user_auth.php';

$result = bookings(['user' => new User($db, 1), 'params' => []]);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resource booking Tests</title>
</head>
<body>
    <h1>Resource booking test page</h1>
    <h2></h2>
    <?=$result ?>
</body>
</html>