<?php
class Validate {
    /**
     * check if authorization header is valid
     * @return string|bool returns authorization token if valid else false
     */
    static function authorization(string|bool $authHeader): string|bool{
        if (!$authHeader) {
            return false;
        }
        $type = explode(' ', $authHeader)[0];
        $token = explode(' ', $authHeader)[1];

        if ($type !== 'Bearer'){
            return false;
        }
        return $token;
    }
}
?>