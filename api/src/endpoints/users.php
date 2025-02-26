<?php
declare (strict_types = 1);

function users($args){
    switch((new Request) -> getMethod()) {
        case 'GET':
            getAllUsers();
            break;
        case 'POST':
            newUser();
            break;
        default:
            ResponseError::methodNotAllowed();
    }
}

function usersId($args) {
    switch((new Request) -> getMethod()) {
        case 'PUT':
            updateUser($args);
            break;
        case 'DELETE':
            deleteUser($args);
            break;
        default:
            ResponseError::methodNotAllowed();
    }
}

function getAllUsers() {
    $db = new DB();

    $response = $db -> query(
        'SELECT user_id, firstname, lastname, email, apartment, role
        FROM users',

        function($row) {  
            return [
                'id' => $row['user_id'],
                'firstname' => $row['firstname'],
                'lastname' => $row['lastname'],
                'email' => $row['email'],
                'apartment' => $row['apartment'],
                'role' => $row['role'],
            ];
        },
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