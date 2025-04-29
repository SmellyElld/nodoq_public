<?php
declare (strict_types = 1);

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function resources($args){
    switch($args['request'] -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::KIOSK, $args['user']);
            return getAllResources($args);
        case 'POST':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            return newResource($args);
        default:
            return ResponseError::methodNotAllowed();
    }
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function resourcesId($args) {
    if ((int) $args['params']['id'] != $args['params']['id']) {
        return ResponseError::badRequest('parameter id is not an integer');
    }

    switch($args['request'] -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::KIOSK, $args['user']);
            return getResource($args);
        case 'PUT':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            return updateResource($args);
        case 'DELETE':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            return deleteResource($args);
        default:
            return ResponseError::methodNotAllowed();
    }
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function getAllResources($args) {
    $db = $args['db'];

    $response = $db -> query(
        'SELECT resource_id, name, description, price, min_booking_time, max_booking_time, booking_interval, booking_limit, color
        FROM resources',
        function ($row) {
            return [
                'id' => $row['resource_id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'price' => $row['price'],
                'bookingTimeMin' => $row['min_booking_time'],
                'bookingTimeMax' => $row['max_booking_time'],
                'bookingInterval' => $row['booking_interval'],
                'maxBookings' => $row['booking_limit'],
                'color' => $row['color']
            ];
        },
        [],[DB::ALWAYS_ARRAY]
    );

    return new Response($response);
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function getResource($args) {
    $resourceId = $args['params']['id'];
    $db = $args['db'];

    $idExists = $db -> itemExists(
        'SELECT resource_id
        FROM resources 
        WHERE resource_id = :id',
        ['id' => $resourceId]
    );
    if (!$idExists) {
        return ResponseError::badRequest('resource does not exist');
    }

    $response = $db -> query(
        'SELECT resource_id, name, description, price, min_booking_time, max_booking_time, booking_interval, booking_limit, color
        FROM resources
        WHERE resource_id = :id',
        function ($row) {
            return [
                'id' => $row['resource_id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'price' => $row['price'],
                'bookingTimeMin' => $row['min_booking_time'],
                'bookingTimeMax' => $row['max_booking_time'],
                'bookingInterval' => $row['booking_interval'],
                'maxBookings' => $row['booking_limit'],
                'color' => $row['color']
            ];
        },
        ['id' => $resourceId]
    );

    return new Response($response);
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function newResource($args) {
    $request = $args['request'];
    $db = $args['db'];
    $data = $request -> getPostData();

    //Validate data
    $pattern = [
        'name' => [Validate::STRING, Validate::REQUIRED],
        'description' => [Validate::STRING],
        'price' => [Validate::FLOAT_POSITIVE, Validate::REQUIRED],
        'bookingTimeMin' => [Validate::TIME, Validate::REQUIRED],
        'bookingTimeMax' => [Validate::TIME, Validate::REQUIRED],
        'bookingInterval' => [Validate::TIME, Validate::REQUIRED],
        'maxBookings' => [Validate::INT_POSITIVE],
        'color' => [Validate::HEX_COLOR]
    ];
    $validatedData = Validate::inputArray($pattern, $data);
    if (!$validatedData['ok']) {
        return ResponseError::badRequest('', $validatedData['validationFailures']);
    }
    $validatedData = $validatedData['export'];

    $time = [
        'bookingTimeMin' => Functions::timeToSec($validatedData['bookingTimeMin']),
        'bookingTimeMax' => Functions::timeToSec($validatedData['bookingTimeMax']),
        'bookingInterval' => Functions::timeToSec($validatedData['bookingInterval']),
    ];
    if($time['bookingTimeMin'] > $time['bookingTimeMax']) ResponseError::badRequest('Min booking time cannot be larger than max booking time');
    if($time['bookingTimeMax'] % $time['bookingInterval'] !== 0) ResponseError::badRequest('booking time max must be divisible by booking interval');

    //Color
    if (!$validatedData['color']) {
        $colors = [
            "#FF5733", // Red-Orange
            "#33FF57", // Green
            "#3357FF", // Blue
            "#FF33A1", // Pink
            "#FFD700", // Gold
            "#8A2BE2", // BlueViolet
            "#00FFFF", // Cyan
            "#FF6347", // Tomato
            "#40E0D0", // Turquoise
            "#FF1493", // DeepPink
            "#4B0082", // Indigo
            "#FF4500", // OrangeRed
            "#2E8B57", // SeaGreen
            "#DA70D6", // Orchid
            "#FFB6C1", // LightPink
            "#20B2AA"  // LightSeaGreen
        ];
        $validatedData['color'] = $colors[random_int(0, count($colors) - 1)];
    }

    //Validate max bookings
    if ($validatedData['maxBookings'] !== false && $validatedData['maxBookings'] != null) {
        if ($validatedData['maxBookings'] <= 0) {
            return ResponseError::badRequest('maxBookings cannot be less than one, it must be positive int');
        }
        if ($validatedData['maxBookings'] != (int) $validatedData['maxBookings']) {
            return ResponseError::badRequest('maxBookings is not of type int');
        }
        $validatedData['maxBookings'] = (int) $validatedData['maxBookings'];
    } else {
        $validatedData['maxBookings'] = null;
    }

    //Insert into db
    $err = $db -> try(
        'INSERT INTO resources (name, description, price, min_booking_time, max_booking_time, booking_interval, booking_limit, color)
        VALUES (:name, :description, :price, :bookingTimeMin, :bookingTimeMax, :bookingInterval, :maxBookings, :color)',
        $validatedData
    );
    if ($err !== true) {
        throw $err;
        return ResponseError::internalError();
    }

    //Respond
    $response = new stdClass();
    $response -> id = $db -> db -> lastInsertId();
    $response -> message = 'Resource added successfully';
    return new Response($response, 201);
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function updateResource($args) {
    $request = $args['request'];
    $db = $args['db'];
    $data = $request -> getPutData();

    //Validate data
    $pattern = [
        'name' => [Validate::STRING],
        'description' => [Validate::STRING],
        'price' => [Validate::FLOAT_POSITIVE],
        'bookingTimeMin' => [Validate::TIME],
        'bookingTimeMax' => [Validate::TIME],
        'bookingInterval' => [Validate::TIME],
        'maxBookings' => [Validate::INT_POSITIVE],
        'color' => [Validate::HEX_COLOR],
        'resourceId' => [Validate::INT_POSITIVE, Validate::REQUIRED],
    ];
    $validatedData = Validate::inputArray($pattern, [...$data, "resourceId" => $args['params']['id']]);
    if (!$validatedData['ok']) {
        return ResponseError::badRequest('', $validatedData['validationFailures']);
    }
    $validatedData = $validatedData['export']; 
    
    //Validate resource id
    $idExists = $db -> itemExists(
        'SELECT resource_id
        FROM resources
        WHERE resource_id = :id',
        ['id' => $validatedData['resourceId']]
    );
    if (!$idExists) return ResponseError::badRequest('resource does not exist');


    if ($validatedData['bookingTimeMin'] || $validatedData['bookingTimeMax'] || $validatedData['bookingInterval']){
        if (!($validatedData['bookingTimeMin'] && $validatedData['bookingTimeMax'] && $validatedData['bookingInterval'])){
            $dbTime = $db -> query(
                'SELECT min_booking_time, max_booking_time, booking_interval
                FROM resources
                WHERE resource_id = :id',
                function ($row) {
                    return [
                        'bookingTimeMin' => $row['min_booking_time'],
                        'bookingTimeMax' => $row['max_booking_time'],
                        'bookingInterval' => $row['booking_interval'],
                    ];
                },
                ['id' => $validatedData['resourceId']]
            );
        }

        $validatedData['bookingTimeMin'] ??= $dbTime['bookingTimeMin'];
        $validatedData['bookingTimeMax'] ??= $dbTime['bookingTimeMax'];
        $validatedData['bookingInterval'] ??= $dbTime['bookingInterval'];
        
        $time = [
            'bookingTimeMin' => Functions::timeToSec($validatedData['bookingTimeMin']),
            'bookingTimeMax' => Functions::timeToSec($validatedData['bookingTimeMax']),
            'bookingInterval' => Functions::timeToSec($validatedData['bookingInterval']),
        ];
        if($time['bookingTimeMin'] > $time['bookingTimeMax']) ResponseError::badRequest('min booking time cannot be larger than max booking time');
        if($time['bookingTimeMax'] % $time['bookingInterval'] !== 0) ResponseError::badRequest('booking time max must be divisible by booking interval');    
    }


    //change key names
    $validatedData['min_booking_time'] = $validatedData['bookingTimeMin'];
    $validatedData['max_booking_time'] = $validatedData['bookingTimeMax'];
    $validatedData['booking_interval'] = $validatedData['bookingInterval'];
    $validatedData['booking_limit'] = $validatedData['maxBookings'];
    $validatedData['resource_id'] = $validatedData['resourceId'];
    unset($validatedData['bookingTimeMin']);
    unset($validatedData['bookingTimeMax']);
    unset($validatedData['bookingInterval']);
    unset($validatedData['maxBookings']);
    unset($validatedData['resourceId']);

    //Build sql statement with parameters
    $setParts = [];
    foreach ($validatedData as $key => $data) {
        if ($data !== null) {
            $setParts[] = "$key = :$key";
        } else {
            unset($validatedData[$key]);
        }
    }
    $setParts = implode(', ', $setParts);
    if ($setParts == '') {
        return ResponseError::badRequest('nothing to update');
    }

    //Update DB
    $err = $db -> try(
        "UPDATE resources
        SET $setParts
        WHERE resource_id = :resource_id",
        [...$validatedData]
    );
    if($err !== true) {
        throw $err;
        return ResponseError::internalError();
    }

    //Respond
    $response = new stdClass();
    $response -> message = 'Resource updated successfully';
    return new Response($response, 200);
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function deleteResource($args) {
    $resourceId = $args['params']['id'];
    $db = $args['db'];

    //Validate resource id
    $idExists = $db -> itemExists(
        'SELECT resource_id
        FROM resources
        WHERE resource_id = :id',
        ['id' => $resourceId]
    );
    if (!$idExists) return ResponseError::badRequest('resource does not exist');

    $err = $db -> try(
        'DELETE FROM resources
        WHERE resource_id = :id',
        ['id' => $resourceId]
    );
    if ($err !== true) {
        throw $err;
        return ResponseError::internalError();
    }

    return new Response([], 204);
}