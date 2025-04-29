<?php
declare (strict_types = 1);
/** @var Test $test */

//Get users
$test -> setArgs([]);
$test -> doTest('Get all users','getAllUsers', 'GET', [], 200);

$userData = [
    "firstname" => "test",
    "lastname" => "user",
    "email" => "testuser@user.mail",
    "password" => "Abcd1234",
    "apartment" => "apart 1",
    "role" => 'user',
];

//Begin transaction
$test -> dbTransactionBegin();

//new user
$test -> doTest('New User', 'users', 'POST', $userData, 201, ['message' => 'User added successfully', 'id']);

$newUID = $test -> lastestTestResponse['id'];

$test -> doTest('Fail adding new user with used email', 'newUser', 'POST', $userData, 400, ['msg' => 'email already in use']);

$test -> setArgs(['id' => $newUID]);
//Get user
unset($userData['password']);
$test -> doTest('Get user', 'usersId', 'GET', [], 200, [...$userData, 'id' => $newUID, 'temporaryPassword' => true, 'isActive' => true]);

//Update user
$test -> doTest('Update User', 'usersId', 'PUT', ['firstname' => 'tester', 'lastname' => 'the user'], 200, ['message' => 'User updated successfully']);

//Fail update to used email
$test -> doTest('Fail to update user with used email', 'usersId', 'PUT', ['email' => 'kiosk@kiosk.kiosk'], 400, ['msg' => 'email already in use']);

//disable user
$test -> doTest('Disable user', 'disable', 'POST', [], 200, ['message' => 'Succesfully disabled user']);

//Enable user
$test -> doTest('Enable user', 'enable', 'POST', [], 200, ['message' => 'Succesfully enabled user']);

//delete user
$test -> doTest('Delete user', 'usersId', 'DELETE', [], 204, []);

//fail to delete non existant user
$test -> doTest('fail to delete non existant user', 'usersId', 'DELETE', [], 400, ['msg' => 'User does not exist']);

//Get user that does not exist
$test -> doTest('Fail getting user that does not exist', 'usersId', 'GET', [], 400);

//disable user
$test -> doTest('Fail to disable non existant user', 'disable', 'POST', [], 400, ['msg' => 'User does not exist']);

//Enable user
$test -> doTest('Fail to enable non existant user', 'enable', 'POST', [], 400, ['msg' => 'User does not exist']);

//Rollback Db
$test -> dbTransactionRollBack();
?>