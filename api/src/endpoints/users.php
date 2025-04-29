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
function users($args){
    switch($args['request'] -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            return getAllUsers($args);
        case 'POST':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            return newUser($args);
        case 'PUT':
            Validate::authorization(Constant::USER, $args['user']);
            return updatePassword($args);
        default:
            return ResponseError::methodNotAllowed();
    }
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function usersId($args) {
    if ((int) $args['params']['id'] != $args['params']['id']) {
        return ResponseError::badRequest('parameter id is not an integer');
    }

    switch($args['request'] -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::USER, $args['user']);
            return getUser($args);
        case 'PUT':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            return updateUser($args);
        case 'DELETE':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            return deleteUser($args);
        default:
            return ResponseError::methodNotAllowed();
    }
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function getUser($args) {
    $currentUId = (int) $args['user'] -> getId();
    $selectedUId = (int) $args['params']['id'];
    $db = $args['db'];

    if (!Validate::authorization(Constant::ADMINISTRATOR, $args['user'], false)) {
        if ($currentUId !== $selectedUId) {
            return ResponseError::forbidden('You are not allowed to get user information about another user');
        }
    } else {
        //Check if user exists
        $userExistst = $db -> itemExists(
            'SELECT user_id
            FROM users
            WHERE user_id = :id',
            ['id' => $selectedUId]
        );
        if (!$userExistst) {
            return ResponseError::badRequest('User does not exist');
        }
    }

    //Get data from db
    $response = $db -> query(
        'SELECT user_id, firstname, lastname, email, apartment, role, is_password_temporary, is_active
        FROM users
        WHERE user_id = :id',

        function($row) {  
            return [
                'id' => $row['user_id'],
                'firstname' => $row['firstname'],
                'lastname' => $row['lastname'],
                'email' => $row['email'],
                'apartment' => $row['apartment'],
                'role' => $row['role'],
                'temporaryPassword' => boolval($row['is_password_temporary']),
                'isActive' => boolval($row['is_active']),
            ];
        },
        ['id' => $selectedUId],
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
function getAllUsers($args) {
    $db = $args['db'];

    $response = $db -> query(
        'SELECT user_id, firstname, lastname, email, apartment, role, is_password_temporary, is_active
        FROM users',

        function($row) {  
            return [
                'id' => $row['user_id'],
                'firstname' => $row['firstname'],
                'lastname' => $row['lastname'],
                'email' => $row['email'],
                'apartment' => $row['apartment'],
                'role' => $row['role'],
                'temporaryPassword' => boolval($row['is_password_temporary']),
                'isActive' => boolval($row['is_active']),
            ];
        },
        [],[DB::ALWAYS_ARRAY]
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
function newUser($args) {
    $db = $args['db'];
    $request = $args['request'];
    $data = $request -> getPostData();

    $validatedData['password'] = Validate::input($data, 'password');
    $validatedData['email'] = Validate::input($data, 'email');
    $validatedData['role'] = Validate::input($data, 'role');
    $validatedData['firstname'] = Validate::input($data, 'firstname', true);
    $validatedData['lastname'] = Validate::input($data, 'lastname', true);
    $validatedData['apartment'] = Validate::input($data, 'apartment', true);

    //Validate data is not null
    $validationErrors = [];
    foreach ($validatedData as $key => $data) {
        if ($data === false) {
            $validationErrors[] = $key;
        }
    }
    if (count($validationErrors) > 0) {
        return ResponseError::badRequest(implode(', ', $validationErrors) . ' not provided or has errors');
    }

    //Check if email is correct
    if (!Validate::email($validatedData['email'])) {
        return ResponseError::badRequest('not an email adress');
    }

    //Check if role exists
    if (!Validate::role($validatedData['role'])) {
        return ResponseError::badRequest('The provided role does not exist');
    }

    if ($db -> itemExists(
        'SELECT email
        FROM users
        WHERE email = :email',
        ['email' => $validatedData['email']]
        )) {
        return ResponseError::badRequest('email already in use');
    }

    if (!Validate::passwordRequirements($validatedData['password'])) {
        return ResponseError::badRequest('password is either to short or to common');
    }
    $passwordHash = password_hash($validatedData['password'], Settings::ALGORITHM);


    $db -> try(
        'INSERT INTO users (email, password_hash, role, firstname, lastname, apartment)
        VALUES (:email, :passwordHash, :role, :firstname, :lastname, :apartment)',
        [
            'email' => $validatedData['email'],
            'passwordHash' => $passwordHash,
            'role' => $validatedData['role'],
            'firstname' => $validatedData['firstname'],
            'lastname' => $validatedData['lastname'],
            'apartment' => $validatedData['apartment'],
        ]);
    
    $response = new stdClass();
    $response -> message = 'User added successfully';
    $response -> id = $db -> db -> lastInsertId();
    return new Response($response, 201);
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function updateUser($args){
    $db = $args['db'];
    $request = $args['request'];
    $data = $request -> getPutData();
    $userId = (int) $args['params']['id'];

    $validatedData['password'] = Validate::input($data, 'password', true);
    $validatedData['email'] = Validate::input($data, 'email', true);
    $validatedData['role'] = Validate::input($data, 'role', true);
    $validatedData['firstname'] = Validate::input($data, 'firstname', true);
    $validatedData['lastname'] = Validate::input($data, 'lastname', true);
    $validatedData['apartment'] = Validate::input($data, 'apartment', true);

    //Validate data is not null
    $validationErrors = [];
    foreach ($validatedData as $key => $data) {
        if ($data === false) {
            $validationErrors[] = $key;
        }
    }
    if (count($validationErrors) > 0) {
        return ResponseError::badRequest(implode(', ', $validationErrors) . ' is empty or has errors');
    }

    //Check if email is correct
    if ($validatedData['email']) {
        if (!Validate::email($validatedData['email'])) {
            return ResponseError::badRequest('not an email adress');
        }
    }

    //Check if role exists
    if ($validatedData['role']) {
        if (!Validate::role($validatedData['role'])) {
            return ResponseError::badRequest('The provided role does not exist');
        }
        if ($args['user'] -> getId() === $userId) {
            return ResponseError::badRequest('Cannot change own role');
        }
    }

    if ($db -> itemExists(
        'SELECT email
        FROM users
        WHERE email = :email',
        ['email' => $validatedData['email']])
    ) {
        return ResponseError::badRequest('email already in use');
    }

    if ($validatedData['password']) {
        if (!Validate::passwordRequirements($validatedData['password'])) {
            return ResponseError::badRequest('password is either to short or to common');
        }
        $validatedData['password_hash'] = password_hash($validatedData['password'], Settings::ALGORITHM);
        $validatedData['is_password_temporary'] = true;
        $validatedData['refresh_token'] = '';
        unset($validatedData['password']);
    }

    //Check if user exists
    if (!$db -> itemExists(
        'SELECT user_id
        FROM users
        WHERE user_id = :id',
        ['id' => $userId])
    ) {
        return ResponseError::badRequest('user does not exist');
    }

    //Build sql statement with parameters
    $setParts = [];
    foreach ($validatedData as $key => $data) {
        if ($data !== null) {
            $setParts[] = "$key = :$key";
        } else {
            unset($validatedData[$key]);
        }
    }
    $setParts = implode(', ', $setParts);
    if ($setParts == '') {
        return ResponseError::badRequest('nothing to update');
    }

    $err = $db -> try(
        "UPDATE users
        SET $setParts
        WHERE user_id = :id",
        [...$validatedData, 'id' => $userId]
    );
    if($err !== true) {
        return ResponseError::internalError();
    }

    $response = new stdClass();
    $response -> message = 'User updated successfully';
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
function updatePassword($args) {
    $db = $args['db'];
    $request = $args['request'];
    $data = $request -> getPutData();
    $userId = $args['user'] -> getId();

    $password = Validate::input($data, 'password');
    if (!$password) {
        return ResponseError::badRequest('password is empty or not provided');
    }
    if(!Validate::passwordRequirements($password)) {
        return ResponseError::badRequest('password is either to short or to common');
    }

    $passwordHash = password_hash($password, Settings::ALGORITHM);
    $err = $db -> try(
        'UPDATE users
        SET password_hash = :passwordHash, is_password_temporary = false, refresh_token = ""
        WHERE user_id = :id',
        ['passwordHash' => $passwordHash, 'id' => $userId]
    );
    if ($err !== true) {
        throw $err;
        return ResponseError::internalError();
    }

    $response = new stdClass();
    $response -> message = 'password changed successfully';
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
function deleteUser($args) {
    $currentUId = (int) $args['user'] -> getId();
    $selectedUId = (int) $args['params']['id'];
    $db = $args['db'];

    if (!($currentUId !== $selectedUId)) {
        return ResponseError::badRequest('Cannot delete the currently logged in account');
    }

    //Check that user exists
    $userExists = $db -> itemExists(
        'SELECT user_id
        FROM users
        WHERE user_id = :id',
        ['id' => $selectedUId]
    );
    if(!$userExists) {
        return ResponseError::badRequest('User does not exist');
    }

    //Delete user
    $err = $db -> try(
        'DELETE FROM users
        WHERE user_id = :id',
        ['id' => $selectedUId]
    );
    if ($err !== true) {
        throw $err;
        return ResponseError::internalError();
    }

    return new Response([], 204, true);
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function disable($args) {
    Validate::requestMethod('POST', $args['request'] -> getMethod());
    if ((int) $args['params']['id'] != $args['params']['id']) {
        return ResponseError::badRequest('parameter id is not an integer');
    }

    $currentUId = (int) $args['user'] -> getId();
    $selectedUId = (int) $args['params']['id'];
    $db = $args['db'];

    if (!($currentUId !== $selectedUId)) {
        return ResponseError::badRequest('Cannot disable currently logged in user');
    }

    //Check that user exists
    $userExists = $db -> itemExists(
        'SELECT user_id
        FROM users
        WHERE user_id = :id',
        ['id' => $selectedUId]
    );
    if(!$userExists) {
        return ResponseError::badRequest('User does not exist');
    }

    $err = $db -> try(
        'UPDATE users
        SET is_active = false, refresh_token = ""
        WHERE user_id = :userId',
        ['userId' => $selectedUId]
    );
    if ($err !== true) {
        throw $err;
        return ResponseError::internalError();
    }

    $response = new stdClass();
    $response -> message = 'Succesfully disabled user';
    return new Response($response, 200);
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function enable($args) {
    Validate::requestMethod('POST', $args['request'] -> getMethod());
    if ((int) $args['params']['id'] != $args['params']['id']) {
        return ResponseError::badRequest('parameter id is not an integer');
    }

    $currentUId = (int) $args['user'] -> getId();
    $selectedUId = (int) $args['params']['id'];
    $db = $args['db'];

    if (!($currentUId !== $selectedUId)) {
        return ResponseError::badRequest('Cannot disable currently logged in user');
    }

    //Check that user exists
    $userExists = $db -> itemExists(
        'SELECT user_id
        FROM users
        WHERE user_id = :id',
        ['id' => $selectedUId]
    );
    if(!$userExists) {
        return ResponseError::badRequest('User does not exist');
    }

    $err = $db -> try(
        'UPDATE users
        SET is_active = true
        WHERE user_id = :userId',
        ['userId' => $selectedUId]
    );
    if ($err !== true) {
        throw $err;
        return ResponseError::internalError();
    }

    $response = new stdClass();
    $response -> message = 'Succesfully enabled user';
    return new Response($response, 200);
}