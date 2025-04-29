<?php
declare (strict_types = 1);

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function login($args){
    include_once 'src/jwt.php';

    $request = $args['request'];

    Validate::requestMethod('POST', $request -> getMethod());
    $db = $args['db'];

    $data = $request -> getPostData();
    //Fail if data not found
    if (!(isset($data['email']) && isset($data['password']))) {
        return ResponseError::badRequest('Incorect data included');
    }

    $email = Validate::email($data['email']);
    if (!$email) {
        return ResponseError::badRequest('email not found');
    }

    $user = $db -> query(
        'SELECT user_id, password_hash, is_active
        FROM users
        WHERE email=:email',
        function($row) {
            return [
                'passwordHash' => $row['password_hash'],
                'id' => $row['user_id'],
                'isActive' => $row['is_active'],
            ];
        },
        ['email' => $email]
    );

    if (!isset($user['passwordHash'])) {
        return ResponseError::badRequest('user or password incorrect');
    }

    if (!$user['isActive']) {
        return ResponseError::forbidden('Account is disabled');
    }

    if (!Validate::password($data['password'], $user['passwordHash'])) {
        return ResponseError::badRequest('user or password incorrect');
    }

    $payload = [
        'userId' => $user['id']
    ];
    $response = new stdClass();
    $response -> accessToken = JWT::encode($payload, Settings::JWT_ACCESS_EXPERATION_TIME);
    $response -> refreshTokenExp = time() + Settings::JWT_REFRESH_EXPERATION_TIME;
    $response -> message = 'Login successful';
    
    $refreshToken = JWT::encode($payload, SETTINGS::JWT_REFRESH_EXPERATION_TIME);
    if ($db -> try(
        'UPDATE users
        SET refresh_token = :refreshToken
        WHERE user_id = :userId
        ',
        ['refreshToken' => $refreshToken, 'userId' => $user['id']]
    )){
        setcookie('refreshToken', $refreshToken, date('U') + Settings::JWT_REFRESH_EXPERATION_TIME, '/', '', true, true);
        return new Response($response, 200);
    };
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function loginKiosk($args) {
    Validate::authorization(Constant::ADMINISTRATOR, $args['user']);

    $request = $args['request'];
    $data = $request -> getPostData();
    $db = $args['db'];

    //Validate
    $pattern = [
        'email' => [Validate::EMAIL, Validate::REQUIRED]
    ];
    $validatedData = Validate::inputArray($pattern, $data);
    if (!$validatedData['ok']) {
        return ResponseError::badRequest('', $validatedData['validationFailures']);
    }
    $validatedData = $validatedData['export'];

    $kioskUser = $db -> query(
        'SELECT user_id, role, is_active
        FROM users
        WHERE email=:email',
        function($row) {
            return [
                'role' => $row['role'],
                'id' => $row['user_id'],
                'isActive' => $row['is_active'],
            ];
        },
        ['email' => $validatedData['email']]
    );

    if (!(isset($kioskUser['role']) && $kioskUser['role'] === 'kiosk')) {
        return ResponseError::forbidden('Not allowed to login to acount other than kiosk');
    }

    if (!$kioskUser['isActive']) {
        return ResponseError::forbidden('Account is disabled');
    }

    //JWT
    $payload = [
        'userId' => $kioskUser['id']
    ];
    $response = new stdClass();
    $response -> accessToken = JWT::encode($payload, Settings::JWT_ACCESS_EXPERATION_TIME);
    $response -> refreshTokenExp = time() + Settings::JWT_REFRESH_EXPERATION_TIME_KIOSK;
    $response -> message = 'Kiosk login successful';
    
    $refreshToken = JWT::encode($payload, SETTINGS::JWT_REFRESH_EXPERATION_TIME_KIOSK);

    if ($db -> try(
        'UPDATE users
        SET refresh_token = :refreshToken
        WHERE user_id = :userId
        ',
        ['refreshToken' => $refreshToken, 'userId' => $kioskUser['id']]
    )){
        setcookie('refreshToken', $refreshToken, date('U') + Settings::JWT_REFRESH_EXPERATION_TIME_KIOSK, '/', '', true, true);
    };
    $db -> try(
        'UPDATE users
        SET refresh_token = null
        WHERE user_id = :id',
        ['id' => $args['user'] -> getId()]
    );
    
    return new Response($response);
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function logout($args) {
    Validate::requestMethod('POST', $args['request'] -> getMethod());

    $userId = $args['user'] -> getId();
    $db = $args['db'];
    $db -> try(
        'UPDATE users
        SET refresh_token = null
        WHERE user_id = :id',
        ['id' => $userId]);
    
    $response = new stdClass();
    $response -> message = 'Logged out successfully';
    return new Response($response);
}


function refreshToken($args) {
    include_once 'src/jwt.php';

    Validate::requestMethod('POST', $args['request'] -> getMethod());
    
    //Validate if refresh cookie exists
    if (!isset($_COOKIE['refreshToken'])) {
        return ResponseError::unauthorized('Refresh token cookie not provided');
    }

    //Validate if token is valid
    if (!JWT::validate($_COOKIE['refreshToken'])) {
        return ResponseError::unauthorized('The provided refresh token has expired or is not valid');
    }

    $userId = JWT::decode($_COOKIE['refreshToken'])['payload']['userId'];

    //Check that it exists in database
    $db = $args['db'];
    if (!$db -> itemExists(
        'SELECT refresh_token
        FROM users
        WHERE user_id = :id and refresh_token = :refreshToken',
        ['id' => $userId, 'refreshToken' => $_COOKIE['refreshToken']])
        ) {
        return ResponseError::unauthorized('Refresh token is not valid');
    }

    $payload = [
        'userId' => $userId
    ];
    $response = new stdClass();
    $response -> accessToken = JWT::encode($payload, Settings::JWT_ACCESS_EXPERATION_TIME);
    return new Response($response);
}
?>