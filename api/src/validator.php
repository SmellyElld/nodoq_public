<?php
class Validate {
    /**
     * Check if authorization header is valid
     * @return string|bool returns authorization token if valid else false
     */
    static function authorizationHeader(string|bool $authHeader): string|bool{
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

    /**
     * Cheks if user is authorized. Sends ResponseError:forbidden if not
     * @return bool if returns = true
     */
    static function authorization(int $roleNeeded, User $user, bool $sendError = true): bool {
        if ($roleNeeded > $user -> getRoleInt()) {
            if ($sendError) {
                ResponseError::forbidden();
            }
            return false;
        }
        return true;
    }

    /**
     * Verify password using its hash
     * @return bool true if valid and false if not
     */
    static function password($password, $passwordHash): bool{
        return password_verify($password, $passwordHash);
    }
    
    /**
     * Check if string is email address
     * @return string|bool returns the string if email and false if not
     */
    static function email(string $email): string|bool {
        $email = trim($email);
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }


    static function hexColor(string $hex): bool {
        return preg_match('/^#([a-fA-F0-9]{6})$/', $hex);
    }


    static function time(string $time): string|bool {
        return preg_match('/^\d+:(?:[0-5]\d):(?:[0-5]\d)$/', $time);
    }

    /**
     * Checks if key exists and if string is safe
     */
    static function input(array $data, string $key, bool $isNull = false): string|bool|null {
        if (!isset($data[$key])) {
            if (!$isNull) {
                return false;
            } else {
                return null;
            }
        }

        $data = trim($data[$key]);
        if ($data === '') {
            return false;
        }
        return $data;
    }

    /**
     * Check if role exists
     */
    static function role(string $role): bool {
        foreach (Settings::ROLES as $settingsRole) {
            if ($role === $settingsRole) {
                return true;
            }
        }
        return false;
    }

    static function passwordRequirements(string $password):bool {
        //Should be changed later
        return true;
    }

    /**
     * Verifies is the request method is the wanted one, if not it will send a method not allowed response
     */
    static function requestMethod ($expectedMethod, $method) {
        if ($expectedMethod !== $method) {
            ResponseError::methodNotAllowed('The requested resource requires another method', $expectedMethod);
        }
    }
}
?>