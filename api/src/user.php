<?php
declare (strict_types = 1);


$token = Validate::authorization(Request::getAuthorizationHeader());
if (!$token) {
    ResponseError::unauthorized();
}
$user = new User($db, JWT::getUserId($token));


class User{
    private int $id;
    private string $role;
    private string $firstname;
    private string $lastname;
    private string $passwordHash;
    private string $apartment;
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
        if (count($userDb) !== 1) {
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

    public function getApartment():string {
        return $this -> apartment;
    }
}

class JWT {
    static function encode(array $payload):string {
        $header = [
            'typ' => 'JWT',
            'alg' => 'none',
        ];
        $payloadFinnished = array_merge($payload, [
            'iss' => Settings::JWT_ISSUER,
            'iat' => date('U'),
            'exp' => date('U') + Settings::JWT_EXPERATION_TIME,
        ]);

        return base64_encode(json_encode($header) . '.' . json_encode($payloadFinnished));
    }
    /**
     * decodes jwt
     * @return array Array with 'header' and 'payload' witch contains arrays
     */
    static function decode(string $token):array {
        $decodedToken = explode('.',base64_decode($token));
        return [
            'header' => (array) json_decode($decodedToken[0]),
            'payload' => (array) json_decode($decodedToken[1]),
        ];
    }
    /**
     * check if token is valid
     * @return bool returns true if valid and false if not
     */
    static function validate(string $token):bool {
        //This function should in the future also check for valid signature

        $payload = JWT::decode($token)['payload'];
        //check if token is out of date
        if ($payload['exp'] < date('U')) {
            return false;
        } else {
            return true;
        }
    }
    static function getUserId(string $token) {
        $payload = JWT::decode($token)['payload'];
        return $payload['userId'];
    }
}
?>