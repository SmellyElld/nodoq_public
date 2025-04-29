<?php
declare (strict_types = 1);

$sourcePath = '../src/';
include_once 'settings.php';
include_once $sourcePath . 'constants.php';
include_once $sourcePath . 'response.php';
include_once $sourcePath . 'request.php';
include_once $sourcePath . 'validator.php';
include_once $sourcePath . 'functions.php';
include_once $sourcePath . 'db.php';
include_once 'userTest.php';
include_once $sourcePath . 'endpoints/bookings.php';
include_once $sourcePath . 'endpoints/resources.php';
include_once $sourcePath . 'endpoints/users.php';
include_once $sourcePath . 'endpoints/users_auth.php';


class Test {
    private DB $db;
    private User $user;
    private Request $request;
    private array $args;
    private bool $isTransactionActive = false;
    private String $currentGroup = '';
    public array $results;
    public array $lastestTestResponse = [];

    const INT = 1;
    const STRING = 2;
    const ARRAY = 3;

    function __construct(int $testUserId) {
        $this -> db = new DB();
        $this -> user = new User($this -> db, $testUserId);
    }

    function __destruct() {
        if ($this -> isTransactionActive) {
            $this -> db -> db -> rollBack();
        }
    }

    function setArgs($params, $user = null, $db = null) {
        $this -> args = ['params' => $params, 'user' => $user ? $user : $this -> user, 'db' => $db ? $db : $this -> db];
    }

    function getArgs() {
        return $this -> args;
    }

    function dbTransactionBegin() {
        $this -> db -> db -> beginTransaction();
        $this -> isTransactionActive = true;
    }

    function dbTransactionRollBack() {
        $this -> db -> db -> rollBack();
        $this -> isTransactionActive = false;
    }

    function addGroup(String $name) {
        $this -> results[$name] = [];
        $this -> currentGroup = $name;
    }

    /**
     * @return array{ok: bool, error: string|null} An associative array with a success flag and optional message.
     */
    function doTest(String $title, callable $testFunc, String $method, Array $data, int $expStatus, array|null $expBody = null) {
        $this -> request = new Request($method, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        try {
            $response = $testFunc([...$this -> args, "request" => $this -> request]);
        }
        catch (Exception $err){
            return $this -> results[$this -> currentGroup][$title] = ['ok' => false, 'error' => print_r($err, true)];
        }

        $responseBody = (array) $response -> responseObject;
        $this -> lastestTestResponse = $responseBody;
        $errors = [];

        //Check if status is as expected
        if ($expStatus !== $response -> statusCode) {
            $errors[] = "Unexpected response status " . $response -> statusCode . " Instead of $expStatus";
        }

        //Check if responseBody is as expected
        if ($expBody) {
            $isValid = true;
            foreach ($expBody as $key => $value) {
                if (!is_int($key)) {
                    if (!(array_key_exists($key, $responseBody) && $responseBody[$key] == $value)) {
                        $isValid = false;
                        break;
                    }
                }
            }
            if (!$isValid) {
                $errors[] = "Unexpected body:<br>" . print_r($responseBody, true) . "<br>Instead of:<br>" . print_r($expBody, true);
            }
        }

        if (count($errors) > 0) {
            return $this -> results[$this -> currentGroup][$title] = ['ok' => false, 'error' => implode('<br>', $errors)];
        }

        return $this -> results[$this -> currentGroup][$title] = ['ok' => true];
    }
}

$test = new Test(1);

$test -> addGroup('Bookings');
include_once './test_bookings.php';
$test -> addGroup('Users');
include_once './test_users.php';
$test -> addGroup('Resources');
include_once './test_resources.php';
$test -> addGroup('User Auth');
include_once './test_user_auth.php';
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
    <?php
        foreach ($test -> results as $group => $groupResult) {
            echo "<h2>$group</h2><div class='group'>";
            foreach ($groupResult as $title => $result) {
                $class = $result['ok'] ? 'success' : 'fail';
                $error = isset($result['error']) ? "<p>{$result['error']}</p>" : '';
                $html = 
                    "
                    <div class='test $class'>
                        <h3>$title</h3>
                        $error
                    </div>
                    ";
    
                echo $html;
            }
            echo "</div>";
        }
    ?>
</body>
<style>
    .success {
        background-color: rgba(44, 255, 44, 0.77);
    }
    .fail {
        background-color: rgba(255, 0, 0, 0.77);
    }
</style>
</html>