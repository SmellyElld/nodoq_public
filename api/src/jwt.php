<?php
declare(strict_types = 1);

class JWT {
    static function encode(array $payload, int $experationTime):string {
        $header = [
            'typ' => 'JWT',
            'alg' => 'none',
        ];
        $payloadFinnished = array_merge($payload, [
            'iss' => Settings::JWT_ISSUER,
            'iat' => (int) date('U'),
            'exp' => date('U') + $experationTime,
        ]);

        return base64_encode(json_encode($header)) . '.' . base64_encode(json_encode($payloadFinnished));
    }
    /**
     * decodes jwt
     * @return array Array with 'header' and 'payload' witch contains arrays
     */
    static function decode(string $token): array {
        if (!$token || $token === 'null') {
            return [];
        }
        $decodedToken = explode('.', $token);
        return [
            'header' => (array) json_decode(base64_decode($decodedToken[0])),
            'payload' => (array) json_decode(base64_decode($decodedToken[1])),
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