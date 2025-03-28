<?php
class Response {

    public int $statusCode = 200;

    function __construct(object|array $responseObject, int $httpStatusCode = 200) {
        $this -> statusCode = $httpStatusCode;
        http_response_code($httpStatusCode);
        Functions::handleCors();
        if ($httpStatusCode !== 204) {
            header('Content-Type: application/json;charset=utf-8');
            $json = json_encode($responseObject, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            if (!(defined('Settings::IS_TEST') && Settings::IS_TEST)) {
                echo $json;
            }
        }
        if (!(defined('Settings::IS_TEST') && Settings::IS_TEST)) {
            exit();
        } else {
            $response = new stdClass();
            $response -> json = $json;
            $response -> status = $httpStatusCode;
            return $response;
        }
    }
}

class ResponseError {

    /**
     * Sends json response with code 400 for bad request
     * @param string $errorMsg error message
     * @param array $errorsArr array<string thing that has error, string the error> 
     */
    static function badRequest(string $errorMsg, array $errorsArr = []) {
        $response = new stdClass();
        $response -> error = 'Bad request';
        if ($errorMsg !== '') {
            $response -> msg = $errorMsg;
        }
        if (count($errorsArr) > 0) {
            $response -> errors = $errorsArr;
        }
        new Response($response, 400);
    }

    static function unauthorized ($errorMsg = 'You need to have a valid auth token to see this') {
        $response = new stdClass();
        $response -> error = 'Unauthorized';
        $response -> msg = $errorMsg;
        new Response($response, 401);
    }

    static function forbidden ($errorMsg = 'You are not allowed to see this') {
        $response = new stdClass();
        $response -> error = 'Forbidden';
        $response -> msg = $errorMsg;
        new Response($response, 403);
    }

    static function notFound ($errorMsg = "The endpoint doesn't exist") {
        $response = new stdClass();
        $response -> error = 'Not Found';
        $response -> msg = $errorMsg;
        new Response($response, 404);
    }

    static function methodNotAllowed ($errorMsg = "The requested resource requires another method", $method = false) {
        $response = new stdClass();
        $response -> error = 'Method Not Allowed';
        $response -> msg = $errorMsg;
        $method && $response -> expected_method = $method;
        new Response($response, 405);
    }

    static function internalError ($errorMsg = 'An error ocured') {
        $response = new stdClass();
        $response -> error = 'Internal Server Error';
        $response -> msg = $errorMsg;
        new Response($response, 500);
    }
}
?>