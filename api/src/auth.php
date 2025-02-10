<?php
class Auth {
    private User $user;

    function __construct($db) {
        $authHeader = getallheaders()['Authorization'] ?? false;
        if (!$authHeader) {
            $err = new ResponseError;
            $err -> unauthorized('Authorization header not found');
        }
        $user = explode(':', base64_decode(substr($authHeader, 6)));
        $userDb = $db -> query(
            'SELECT pk, username, pwd_hash, email 
            FROM users 
            WHERE username = :username',

            function($col){
                return ['id' => $col['pk'], 'username' => $col['username'], 'pwdHash' => $col['pwd_hash'], 'email' => $col['email']];
            },

            ['username' => $user[0]]
        );
        if (count($userDb) !== 1) {
            $err = new ResponseError;
            $err -> unauthorized('Could not find user');
        }
        if (!password_verify($user[1], $userDb[0]['pwdHash'])) {
            $err = new ResponseError;
            $err -> forbidden('Wrong password');
        }
        $this -> user = new User($userDb[0]['id'], $userDb[0]['username'], $userDb[0]['pwdHash'], $userDb[0]['email'] ?? '');
    }

    function getUser(){
        return $this -> user;
    }
}

class User{
    private int $id;
    private string $username;
    private string $pwdHash;
    private string $email;

    function __construct($id, $username, $pwdHash, $email){
        $this -> id = $id;
        $this -> username = $username;
        $this -> pwdHash = $pwdHash;
        $this -> email = $email;
    }

    function getId() {
        return $this -> id;
    }

    function getUsername() {
        return $this -> username;
    }

    function getPwdHash() {
        return $this -> pwdHash;
    }

    function getEmail() {
        return $this -> email;
    }
}
?>