<?php
declare (strict_types = 1);

function users($args){
    switch((new Request) -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            getAllUsers();
            break;
        case 'POST':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            newUser();
            break;
        case 'PUT':
            Validate::authorization(Constant::USER, $args['user']);
            updatePassword($args);
            break;
        default:
            ResponseError::methodNotAllowed();
    }
}


function usersId($args) {
    if ((int) $args['params']['id'] != $args['params']['id']) {
        ResponseError::badRequest('parameter id is not an integer');
    }

    switch((new Request) -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::USER, $args['user']);
            getUser($args);
            break;
        case 'PUT':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            updateUser($args);
            break;
        case 'DELETE':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            deleteUser($args);
            break;
        default:
            ResponseError::methodNotAllowed();
    }
}


function getUser($args) {
    $currentUId = (int) $args['user'] -> getId();
    $selectedUId = (int) $args['params']['id'];
    $db = new DB();

    if (!Validate::authorization(Constant::ADMINISTRATOR, $args['user'], false)) {
        if ($currentUId !== $selectedUId) {
            ResponseError::forbidden('You are not allowed to get user information about another user');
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
            ResponseError::badRequest('User does not exist');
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

    new Response($response);
}


function getAllUsers() {
    $db = new DB();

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

    new Response($response);
}


function newUser() {
    $db = new DB();
    $request = new Request();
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
        ResponseError::badRequest(implode(', ', $validationErrors) . ' not provided or has errors');
    }

    //Check if email is correct
    if (!Validate::email($validatedData['email'])) {
        ResponseError::badRequest('not an email adress');
    }

    //Check if role exists
    if (!Validate::role($validatedData['role'])) {
        ResponseError::badRequest('The provided role does not exist');
    }

    if ($db -> itemExists(
        'SELECT email
        FROM users
        WHERE email = :email',
        ['email' => $validatedData['email']]
        )) {
        ResponseError::badRequest('email already in use');
    }

    if (!Validate::passwordRequirements($validatedData['password'])) {
        ResponseError::badRequest('password is either to short or to common');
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
    new Response($response, 201);
}


function updateUser($args){
    $db = new DB();
    $request = new Request();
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
        ResponseError::badRequest(implode(', ', $validationErrors) . ' is empty or has errors');
    }

    //Check if email is correct
    if ($validatedData['email']) {
        if (!Validate::email($validatedData['email'])) {
            ResponseError::badRequest('not an email adress');
        }
    }

    //Check if role exists
    if ($validatedData['role']) {
        if (!Validate::role($validatedData['role'])) {
            ResponseError::badRequest('The provided role does not exist');
        }
        if ($args['user'] -> getId() === $userId) {
            ResponseError::badRequest('Cannot change own role');
        }
    }

    if ($db -> itemExists(
        'SELECT email
        FROM users
        WHERE email = :email',
        ['email' => $validatedData['email']])
    ) {
        ResponseError::badRequest('email already in use');
    }

    if ($validatedData['password']) {
        if (!Validate::passwordRequirements($validatedData['password'])) {
            ResponseError::badRequest('password is either to short or to common');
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
        ResponseError::badRequest('user does not exist');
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
        ResponseError::badRequest('nothing to update');
    }

    $err = $db -> try(
        "UPDATE users
        SET $setParts
        WHERE user_id = :id",
        [...$validatedData, 'id' => $userId]
    );
    if($err !== true) {
        ResponseError::internalError();
    }

    $response = new stdClass();
    $response -> message = 'User updated successfully';
    new Response($response);
}


function updatePassword($args) {
    $db = new DB();
    $request = new Request();
    $data = $request -> getPutData();
    $userId = $args['user'] -> getId();

    $password = Validate::input($data, 'password');
    if (!$password) {
        ResponseError::badRequest('password is empty or not provided');
    }
    if(!Validate::passwordRequirements($password)) {
        ResponseError::badRequest('password is either to short or to common');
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
        ResponseError::internalError();
    }

    $response = new stdClass();
    $response -> message = 'password changed successfully';
    new Response($response);
}


function deleteUser($args) {
    $currentUId = (int) $args['user'] -> getId();
    $selectedUId = (int) $args['params']['id'];
    $db = new DB();

    if (!($currentUId !== $selectedUId)) {
        ResponseError::badRequest('Cannot delete the currently logged in account');
    }

    //Check that user exists
    $userExists = $db -> itemExists(
        'SELECT user_id
        FROM users
        WHERE user_id = :id',
        ['id' => $selectedUId]
    );
    if(!$userExists) {
        ResponseError::badRequest('User does not exist');
    }

    //Delete user
    $err = $db -> try(
        'DELETE FROM users
        WHERE user_id = :id',
        ['id' => $selectedUId]
    );
    if ($err !== true) {
        throw $err;
        ResponseError::internalError();
    }

    new Response([], 204, true);
}


function disable($args) {
    Validate::requestMethod('POST', (new Request) -> getMethod());
    if ((int) $args['params']['id'] != $args['params']['id']) {
        ResponseError::badRequest('parameter id is not an integer');
    }

    $currentUId = (int) $args['user'] -> getId();
    $selectedUId = (int) $args['params']['id'];
    $db = new DB();

    if (!($currentUId !== $selectedUId)) {
        ResponseError::badRequest('Cannot disable currently logged in user');
    }

    //Check that user exists
    $userExists = $db -> itemExists(
        'SELECT user_id
        FROM users
        WHERE user_id = :id',
        ['id' => $selectedUId]
    );
    if(!$userExists) {
        ResponseError::badRequest('User does not exist');
    }

    $err = $db -> try(
        'UPDATE users
        SET is_active = false, refresh_token = ""
        WHERE user_id = :userId',
        ['userId' => $selectedUId]
    );
    if ($err !== true) {
        throw $err;
        ResponseError::internalError();
    }

    $response = new stdClass();
    $response -> message = 'Succesfully disabled user';
    new Response($response, 200);
}


function enable($args) {
    Validate::requestMethod('POST', (new Request) -> getMethod());
    if ((int) $args['params']['id'] != $args['params']['id']) {
        ResponseError::badRequest('parameter id is not an integer');
    }

    $currentUId = (int) $args['user'] -> getId();
    $selectedUId = (int) $args['params']['id'];
    $db = new DB();

    if (!($currentUId !== $selectedUId)) {
        ResponseError::badRequest('Cannot disable currently logged in user');
    }

    //Check that user exists
    $userExists = $db -> itemExists(
        'SELECT user_id
        FROM users
        WHERE user_id = :id',
        ['id' => $selectedUId]
    );
    if(!$userExists) {
        ResponseError::badRequest('User does not exist');
    }

    $err = $db -> try(
        'UPDATE users
        SET is_active = true
        WHERE user_id = :userId',
        ['userId' => $selectedUId]
    );
    if ($err !== true) {
        throw $err;
        ResponseError::internalError();
    }

    $response = new stdClass();
    $response -> message = 'Succesfully enabled user';
    new Response($response, 200);
}