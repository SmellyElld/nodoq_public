<?php
class Response {

    public int $statusCode = 200;

    function __construct(object $responseObject, int $httpStatusCode = 200) {
        $this -> statusCode = $httpStatusCode;
        http_response_code($httpStatusCode);
        header('Content-Type: application/json;charset=utf-8');
        //cors
        if(Settings::ALLOW_CORS) {
            header('Access-Control-Allow-Origin: *');
        }
        echo json_encode($responseObject, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit();  
    }
}

class ResponseError {

    /**
     * Sends json response with code 400 for bad request
     * @param string $errorMsg error message
     */
    static function badRequest(string $errorMsg) {
        $response = new stdClass();
        $response -> error = 'Bad request';
        $response -> msg = $errorMsg;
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

    /**
     * Verifies is the request method is the wanted one, if not it will send an method not allowed response
     */
    function verifyRequestMethod ($expectedMethod, $method) {
        if ($expectedMethod !== $method) {
            $this -> methodNotAllowed('The requested resource requires another method', $expectedMethod);
        }
    }
}
?>