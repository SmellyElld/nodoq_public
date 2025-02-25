<?php
declare (strict_types = 1);

function login(){
    include_once 'src/jwt.php';

    $request = new Request();

    Validate::requestMethod('POST', $request -> getMethod());
    $db = new DB();

    $data = $request -> getPostData();
    //Fail if data not found
    if (!(isset($data['email']) && isset($data['password']))) {
        ResponseError::badRequest('Incorect data included');
    }

    $email = Validate::email($data['email']);
    if (!$email) {
        ResponseError::badRequest('email not found');
    }

    $user = $db -> query(
        'SELECT user_id, password_hash
        FROM users
        WHERE email=:email',
        function($row) {
            return ['passwordHash' => $row['password_hash'], 'id' => $row['user_id']];
        },
        ['email' => $email]
    );

    if (!$user['passwordHash']) {
        ResponseError::badRequest('User not found');
    }

    if (!Validate::password($data['password'], $user['passwordHash'])) {
        ResponseError::badRequest('password incorect');
    }

    $payload = [
        'userId' => $user['id']
    ];
    $response = new stdClass();
    $response -> accessToken = JWT::encode($payload, Settings::JWT_ACCESS_EXPERATION_TIME);
    $response -> message = 'Login successful';
    
    $refreshToken = JWT::encode($payload, SETTINGS::JWT_REFRESH_EXPERATION_TIME);
    if ($db -> try(
        'UPDATE users
        SET refresh_token = :refreshToken
        WHERE user_id = :userId
        ',
        ['refreshToken' => $refreshToken, 'userId' => $user['id']]
    )){
        setcookie('refreshToken', $refreshToken, date('U') + Settings::JWT_REFRESH_EXPERATION_TIME, '', '', true, true);
        new Response($response, 200);
    };
}

function logout($args) {
    Validate::requestMethod('POST', (new Request) -> getMethod());

    $userId = $args['user'] -> getId();
    $db = new DB();
    $db -> try(
        'UPDATE users
        SET refresh_token = null
        WHERE user_id = :id',
        ['id' => $userId]);
    
    $response = new stdClass();
    $response -> message = 'Logged out successfully';
    new Response($response);
}

function refreshToken() {
    include_once 'src/jwt.php';

    Validate::requestMethod('POST', (new Request) -> getMethod());
    
    //Validate if refresh cookie exists
    if (!isset($_COOKIE['refreshToken'])) {
        ResponseError::unauthorized('Refresh token cookie not provided');
    }

    //Validate if token is valid
    if (!JWT::validate($_COOKIE['refreshToken'])) {
        ResponseError::unauthorized('The provided refresh token has expired or is not valid');
    }

    $userId = JWT::decode($_COOKIE['refreshToken'])['payload']['userId'];

    //Check that it exists in database
    $db = new DB();
    if (!$db -> itemExists(
        'SELECT refresh_token
        FROM users
        WHERE user_id = :id and refresh_token = :refreshToken',
        ['id' => $userId, 'refreshToken' => $_COOKIE['refreshToken']])
        ) {
        ResponseError::unauthorized('Refresh token is not valid');
    }

    $payload = [
        'userId' => $userId
    ];
    $response = new stdClass();
    $response -> accessToken = JWT::encode($payload, Settings::JWT_ACCESS_EXPERATION_TIME);
    new Response($response);
}


function womp($args) {
    $res = new stdClass();
    $res -> user = print_r($args['user'], true);
    new Response($res);
}
?>