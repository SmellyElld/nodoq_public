<?php
declare (strict_types = 1);

include_once 'src/settings.php';
include_once 'src/constants.php';
include_once 'src/response.php';
include_once 'src/request.php';
include_once 'src/validator.php';
include_once 'src/functions.php';
include_once 'src/db.php';
include_once 'src/routes.php';
include_once 'src/router.php';

(new ResponseError) -> internalError();
?>