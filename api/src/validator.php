<?php
class Validate {
    public const NONE = 0;
    public const REQUIRED = 1;
    public const STRING = 2;
    public const INT = 3;
    public const INT_POSITIVE = 4;
    public const FLOAT = 100;
    public const FLOAT_POSITIVE = 101;
    public const TIME = 5;
    public const DATETIME = 6;
    public const EMAIL = 7;
    public const HEX_COLOR = 9;
    public const ROLE = 10;


    /**
     * Check if authorization header is valid
     * @return string|bool returns authorization token if valid else false
     */
    static function authorizationHeader(string|bool $authHeader, $tokenMinLength): string|bool{
        if (!$authHeader) {
            return false;
        }
        $type = explode(' ', $authHeader)[0];
        $token = explode(' ', $authHeader)[1];
        
        if ($type !== 'Bearer'){
            return false;
        }

        if (strlen($authHeader) < $tokenMinLength) {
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

    static function date(string $date, string $format): bool {
        $dateObj = DateTime::createFromFormat($format, $date);
        return $dateObj && $dateObj -> format($format) === $date;
    }

    static function passwordRequirements(string $password): bool {
        //Should be changed later
        return true;
    }

    /**
     * Verifies is the request method is the wanted one, if not it will send a method not allowed response
     */
    static function requestMethod ($expectedMethod, $method) {
        if ($expectedMethod !== $method) {
            return ResponseError::methodNotAllowed('The requested resource requires another method', $expectedMethod);
        }
    }

    /**
     * Validates array values
     * @param array $patterns ['key' => array<int, validation constant>
     * @param array $data ['key' => the data that will be validated based on patern constant]
     * @return array{export: array<string, mixed>, validationFailures: array<string, array<int, string>>, ok: bool}
     */
    static function inputArray (array $patterns, array $data): array {
        $return['export'] = [];
        $return['validationFailures'] = [];

        foreach ($patterns as $key => $patternArr) {
            $patternArr = (array) $patternArr;

            if (!isset($data[$key])) {
                $return['export'][$key] = null;
                if (in_array(Validate::REQUIRED, $patternArr)) {
                    $return['validationFailures'][$key] = "$key is required but not given";
                }
                continue;
            }
            $return['export'][$key] = $data[$key];

            foreach ($patternArr as $pattern) {            
                switch ($pattern) {
                    case Validate::NONE:
                        break;
                    case Validate::REQUIRED:
                        break;
                    case Validate::STRING:
                        if (trim($data[$key] === '')) {
                            $return['validationFailures'][$key][] = "$key is not a valid string";
                        }
                        break;
                    case Validate::INT:
                        if ((int) $data[$key] != $data[$key]) {
                            $return['validationFailures'][$key][] = "$key is not an integer";
                        } else {
                            $return['export'][$key] = (int) $data[$key];
                        }
                        break;
                    case Validate::INT_POSITIVE:
                        if ((int) $data[$key] != $data[$key] || (int) $data[$key] < 0) {
                            $return['validationFailures'][$key][] = "$key is not a positive integer or 0";
                        } else {
                            $return['export'][$key] = (int) $data[$key];
                        }
                        break;
                    case Validate::FLOAT:
                        if ((float) $data[$key] != $data[$key]) {
                            $return['validationFailures'][$key][] = "$key is not float";
                        } else {
                            $return['export'][$key] = (float) $data[$key];
                        }
                        break;
                    case Validate::FLOAT_POSITIVE:
                        if ((float) $data[$key] != $data[$key] || (float) $data[$key] < 0) {
                            $return['validationFailures'][$key][] = "$key is not a positive float or 0";
                        } else {
                            $return['export'][$key] = (float) $data[$key];
                        }
                        break;
                    case Validate::TIME:
                        if (!Validate::time($data[$key])) {
                            $return['validationFailures'][$key][] = "$key is not in format HH:MM:SS";
                        }
                        break;
                    case Validate::DATETIME:
                        if (!Validate::date($data[$key], DateTime::ATOM)) {
                            $return['validationFailures'][$key][] = "$key is not in format of ISO8601";
                        }
                        break;
                    case Validate::EMAIL:
                        if (!Validate::email($data[$key])) {
                            $return['validationFailures'][$key][] = "$key is not a valid email address";
                        }
                        break;
                    case Validate::HEX_COLOR:
                        if (!Validate::hexColor($data[$key])) {
                            $return['validationFailures'][$key][] = "$key is not a hex color";
                        }
                        break;
                    case Validate::ROLE:
                        if (!Validate::role($data[$key])) {
                            $return['validationFailures'][$key][] = "$key is not a role";
                        }
                    default:
                        throw new ErrorException("Patterns array must have valid patterns, $key pattern is not valid");
                }
            }

            if (isset($return['validationFailures'][$key])) {
                $return['validationFailures'][$key] = implode(', ', $return['validationFailures'][$key]);
            }
        }

        //set ok value
        if(count($return['validationFailures']) === 0) {
            $return['ok'] = true;
        } else {
            $return['ok'] = false;
        }

        return $return;
    }
}
?>