<?php
class Request {

    public object $post;
    public object $put;
    public array $get;

    function __construct() {
        $requestData = file_get_contents('php://input');
        $rMethod = $_SERVER['REQUEST_METHOD'];

        if(isset(getallheaders()["Content-Type"])){
            $requestContentType = getallheaders()["Content-Type"];
        } else {
            $requestContentType = null;
        }
        if($this -> json_validate($requestData)){
            switch($rMethod){
                case "POST":
                    $this -> post = json_decode(file_get_contents('php://input'));
                    break;
                case "PUT":
                    $this -> put = json_decode(file_get_contents('php://input'));
                    break;
                case "DELETE":
                    break;
                case "GET":
                    $this -> get = $_GET;
                    break;        
            }
        } elseif(($rMethod === "PUT" || $rMethod === "POST") && ($requestContentType !== "application/json" && $requestContentType !== null)){
            ResponseError::badRequest('Json request body expected');
        } else {
            $this -> post = new stdClass();
            $this -> put = new stdClass();
            $this -> get = $_GET;
        }
    }

    function json_validate(string $string): bool {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    function getGetData() {
        return $this -> get;
    }

    function getPostData() {
        return $this -> post;
    }

    function getPutData() {
        return $this -> put;
    }

    function getMethod() {
        return $_SERVER['REQUEST_METHOD'];
    }

    static function getAuthorizationHeader() {
        return getallheaders()['Authorization'] ?? false;
    }

    function validateMethod(string $requestedMethod): void{
        if (strtolower($_SERVER['REQUEST_METHOD']) !== strtolower($requestedMethod)){
            ResponseError::methodNotAllowed('The requested resource requires annother method', strtoupper($requestedMethod));
        }
    }
}
?>