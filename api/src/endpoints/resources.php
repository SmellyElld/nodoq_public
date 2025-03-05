<?php
declare (strict_types = 1);


function resources($args){
    switch((new Request) -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::KIOSK, $args['user']);
            getAllResources();
            break;
        case 'POST':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            newResource();
            break;
        default:
            ResponseError::methodNotAllowed();
    }
}

function resourcesId($args) {
    switch((new Request) -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::KIOSK, $args['user']);
            getResource($args);
            break;
        case 'PUT':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            updateResource($args);
            break;
        case 'DELETE':
            Validate::authorization(Constant::ADMINISTRATOR, $args['user']);
            deleteResource($args);
            break;
        default:
            ResponseError::methodNotAllowed();
    }
}


function getAllResources() {
    $db = new DB();

    $response = $db -> query(
        'SELECT resource_id, name, description, price, min_booking_time, max_booking_time, booking_interval, booking_limit, color
        FROM resources',
        function ($row) {
            return [
                'id' => $row['resource_id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'price' => $row['price'],
                'BookingTimeMin' => $row['min_booking_time'],
                'BookingTimeMax' => $row['max_booking_time'],
                'bookingInterval' => $row['booking_interval'],
                'maxBookings' => $row['booking_limit'],
                'color' => $row['color']
            ];
        }
    );

    new Response($response);
}

function getResource($args) {
    $resourceId = $args['params']['id'];
    $db = new DB();

    $idExists = $db -> itemExists(
        'SELECT resource_id
        FROM resources 
        WHERE resource_id = :id',
        ['id' => $resourceId]
    );
    if (!$idExists) {
        ResponseError::badRequest('resource does not exist');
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
                'BookingTimeMin' => $row['min_booking_time'],
                'BookingTimeMax' => $row['max_booking_time'],
                'bookingInterval' => $row['booking_interval'],
                'maxBookings' => $row['booking_limit'],
                'color' => $row['color']
            ];
        },
        ['id' => $resourceId]
    );

    new Response($response);
}

function newResource() {
    $request = New Request();
    $db = new DB();
    $data = $request -> getPostData();

    $validatedData['name'] = Validate::input($data, 'name');
    $validatedData['description'] = Validate::input($data, 'description');
    $validatedData['price'] = Validate::input($data, 'price');
    $validatedData['bookingTimeMin'] = Validate::input($data, 'bookingTimeMin');
    $validatedData['bookingTimeMax'] = Validate::input($data, 'bookingTimeMax');
    $validatedData['bookingInterval'] = Validate::input($data, 'bookingInterval');
    $validatedData['color'] = Validate::input($data, 'color');
    $validatedData['maxBookings'] = Validate::input($data, 'maxBookings', true);
        
    //Validate inputs
    $validationErrors = [];
    foreach ($validatedData as $key => $data) {
        if ($data === false) {
            $validationErrors[] = $key;
        }
    }
    if (count($validationErrors) > 0) {
        ResponseError::badRequest(implode(', ', $validationErrors) . ' not provided or has errors');
    }

    //validate time
    if (!Validate::time($validatedData['bookingTimeMin'])) ResponseError::badRequest('bookingTimeMin is not the correct time format of HH:MM:SS');
    if (!Validate::time($validatedData['bookingTimeMax'])) ResponseError::badRequest('bookingTimeMax is not the correct time format of HH:MM:SS');
    if (!Validate::time($validatedData['bookingInterval'])) ResponseError::badRequest('bookingInterval is not the correct time format of HH:MM:SS');

    $time = [
        'bookingTimeMin' => Functions::timeToSec($validatedData['bookingTimeMin']),
        'bookingTimeMax' => Functions::timeToSec($validatedData['bookingTimeMax']),
        'bookingInterval' => Functions::timeToSec($validatedData['bookingInterval']),
    ];
    if($time['bookingTimeMin'] > $time['bookingTimeMax']) ResponseError::badRequest('Min booking time cannot be larger than max booking time');
    if($time['bookingTimeMax'] % $time['bookingInterval'] !== 0) ResponseError::badRequest('booking time max must be divisible by booking interval');


    //validate price
    if($validatedData['price'] != (float) $validatedData['price']) {
        ResponseError::badRequest('price is not of type float');
    }
    $validatedData['price'] = (float) $validatedData['price'];


    //Validate max bookings
    if ($validatedData['maxBookings'] !== false && $validatedData['maxBookings'] != null) {
        if ($validatedData['maxBookings'] <= 0) {
            ResponseError::badRequest('maxBookings cannot be less than one, it must be positive int');
        }
        if ($validatedData['maxBookings'] != (int) $validatedData['maxBookings']) {
            ResponseError::badRequest('maxBookings is not of type int');
        }
        $validatedData['maxBookings'] = (int) $validatedData['maxBookings'];
    } else {
        $validatedData['maxBookings'] = null;
    }


    //Validate color
    if (!Validate::hexColor($validatedData['color'])) {
        ResponseError::badRequest('Color must be hex color string');
    }
    $validatedData['color'] = strtolower($validatedData['color']);

    //Insert into db
    $err = $db -> try(
        'INSERT INTO resources (name, description, price, min_booking_time, max_booking_time, booking_interval, booking_limit, color)
        VALUES (:name, :description, :price, :bookingTimeMin, :bookingTimeMax, :bookingInterval, :maxBookings, :color)',
        $validatedData
    );
    if ($err !== true) {
        throw $err;
        ResponseError::internalError();
    }

    //Respond
    $response = new stdClass();
    $response -> id = $db -> db -> lastInsertId();
    $response -> message = 'Resource added successfully';
    new Response($response, 201);
}

function updateResource($args) {
    $resourceId = $args['params']['id'];
    $request = New Request();
    $db = new DB();
    $data = $request -> getPutData();

    $validatedData['name'] = Validate::input($data, 'name', true);
    $validatedData['description'] = Validate::input($data, 'description', true);
    $validatedData['price'] = Validate::input($data, 'price', true);
    $validatedData['bookingTimeMin'] = Validate::input($data, 'bookingTimeMin', true);
    $validatedData['bookingTimeMax'] = Validate::input($data, 'bookingTimeMax', true);
    $validatedData['bookingInterval'] = Validate::input($data, 'bookingInterval', true);
    $validatedData['color'] = Validate::input($data, 'color', true);
    $validatedData['maxBookings'] = Validate::input($data, 'maxBookings', true);
       
    //Validate inputs
    $validationErrors = [];
    foreach ($validatedData as $key => $data) {
        if ($data === false) {
            $validationErrors[] = $key;
        }
    }
    if (count($validationErrors) > 0) {
        ResponseError::badRequest(implode(', ', $validationErrors) . ' not provided or has errors');
    }


    //Validate resource id
    $idExists = $db -> itemExists(
        'SELECT resource_id
        FROM resources
        WHERE resource_id = :id',
        ['id' => $resourceId]
    );
    if (!$idExists) ResponseError::badRequest('resource does not exist');


    //validate time
    if ($validatedData['bookingTimeMin']){
        if (!Validate::time($validatedData['bookingTimeMin'])) ResponseError::badRequest('bookingTimeMin is not the correct time format of HH:MM:SS');
    } else $validatedData['bookingTimeMin'] = null;
    if ($validatedData['bookingTimeMax']) {
        if (!Validate::time($validatedData['bookingTimeMax'])) ResponseError::badRequest('bookingTimeMax is not the correct time format of HH:MM:SS');
    } else $validatedData['bookingTimeMax'] = null;
    if ($validatedData['bookingInterval']) {
        if (!Validate::time($validatedData['bookingInterval'])) ResponseError::badRequest('bookingInterval is not the correct time format of HH:MM:SS'); 
    } else $validatedData['bookingInterval'] = null;
    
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
                ['id' => $resourceId]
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
        if($time['bookingTimeMin'] > $time['bookingTimeMax']) ResponseError::badRequest('Min booking time cannot be larger than max booking time');
        if($time['bookingTimeMax'] % $time['bookingInterval'] !== 0) ResponseError::badRequest('booking time max must be divisible by booking interval');    
    }


    //validate price
    if ($validatedData['price']) {
        if($validatedData['price'] != (float) $validatedData['price']) {
            ResponseError::badRequest('price is not of type float');
        }
        $validatedData['price'] = (float) $validatedData['price'];
    }


    //Validate max bookings
    if ($validatedData['maxBookings'] !== false && $validatedData['maxBookings'] != null) {
        if ($validatedData['maxBookings'] <= 0) {
            ResponseError::badRequest('maxBookings cannot be less than one, it must be positive int');
        }
        if ($validatedData['maxBookings'] != (int) $validatedData['maxBookings']) {
            ResponseError::badRequest('maxBookings is not of type int');
        }
        $validatedData['maxBookings'] = (int) $validatedData['maxBookings'];
    }

    //Validate color
    if ($validatedData['color']){
        if (!Validate::hexColor($validatedData['color'])) {
            ResponseError::badRequest('Color must be hex color string');
        }
        $validatedData['color'] = strtolower($validatedData['color']);
    }

    //change key names
    $validatedData['min_booking_time'] = $validatedData['bookingTimeMin'];
    $validatedData['max_booking_time'] = $validatedData['bookingTimeMax'];
    $validatedData['booking_interval'] = $validatedData['bookingInterval'];
    $validatedData['booking_limit'] = $validatedData['maxBookings'];
    unset($validatedData['bookingTimeMin']);
    unset($validatedData['bookingTimeMax']);
    unset($validatedData['bookingInterval']);
    unset($validatedData['maxBookings']);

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
        ResponseError::badRequest('nothing to update');
    }

    //Update DB
    $err = $db -> try(
        "UPDATE resources
        SET $setParts
        WHERE resource_id = :id",
        [...$validatedData, 'id' => $resourceId]
    );
    if($err !== true) {
        throw $err;
        ResponseError::internalError();
    }

    //Respond
    $response = new stdClass();
    $response -> message = 'Resource updated successfully';
    new Response($response, 200);
}

function deleteResource($args) {
    $resourceId = $args['params']['id'];
    $db = new DB();

    //Validate resource id
    $idExists = $db -> itemExists(
        'SELECT resource_id
        FROM resources
        WHERE resource_id = :id',
        ['id' => $resourceId]
    );
    if (!$idExists) ResponseError::badRequest('resource does not exist');

    $err = $db -> try(
        'DELETE FROM resources
        WHERE resource_id = :id',
        ['id' => $resourceId]
    );
    if ($err !== true) {
        throw $err;
        ResponseError::internalError();
    }

    new Response([], 204);
}