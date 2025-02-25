<?php
declare (strict_types = 1);
include_once 'src/jwt.php';

//Check if auth header exists and is correct
$token = Validate::authorization(Request::getAuthorizationHeader());
if (!$token) {
    ResponseError::unauthorized();
}

//Check if token is valid
if (!JWT::validate($token)) {
    ResponseError::unauthorized('The provided access token is not valid');
}

$db = new DB();
$user = new User($db, JWT::getUserId($token));

//Respond with error if user does not have permissions
if($routeObject -> route -> permissions > $user -> getRoleInt()) {
    ResponseError::forbidden();
}

class User{
    private int $id;
    private string $role;
    private ?string $firstname;
    private ?string $lastname;
    private string $passwordHash;
    private ?string $apartment;
    private string $email;

    //get user info from db
    function __construct(DB $db, int $userId) {
        $userDb = $db -> query(
            'SELECT user_id, lastname, firstname, email, role, apartment, password_hash
            FROM users 
            WHERE user_id = :id',

            function($col){
                return ['userId' => $col['user_id'], 'firstname' => $col['firstname'], 'lastname' => $col['lastname'], 'passwordHash' => $col['password_hash'], 'email' => $col['email'], 'role' => $col['role'], 'apartment' => $col['apartment']];
            },

            ['id' => $userId]
        );
        if (count($userDb) === 0) {
            ResponseError::unauthorized('Could not find user');
        }
        $this -> id = $userDb['userId'];
        $this -> email = $userDb['email'];
        $this -> role = $userDb['role'];
        $this -> firstname = $userDb['firstname'];
        $this -> lastname = $userDb['lastname'];
        $this -> passwordHash = $userDb['passwordHash'];
        $this -> apartment = $userDb['apartment'];
    }

    public function getId():int {
        return $this -> id;
    }

    public function getName():array {
        return ['firstname' => $this -> firstname, 'lastname' => $this -> lastname];
    }

    public function getPwdHash():string {
        return $this -> passwordHash;
    }

    public function getEmail():string {
        return $this -> email;
    }

    public function getRole():string {
        return $this -> role;
    }

    public function getRoleInt():int {
        switch ($this -> role) {
            case 'kiosk':
                return Constant::KIOSK;
            case 'user':
                return Constant::USER;
            case 'administrator':
                return Constant::ADMINISTRATOR;
            default:
                return -1;
        }
    }

    public function getApartment():string {
        return $this -> apartment;
    }
}
?>