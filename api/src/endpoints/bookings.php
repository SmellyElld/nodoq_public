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
function bookings($args){
    switch($args['request'] -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::KIOSK, $args['user']);
            return getBookings($args);
        case 'POST':
            Validate::authorization(Constant::USER, $args['user']);
            return newBooking($args);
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
function bookingsId($args) {
    if ((int) $args['params']['id'] != $args['params']['id']) {
        return ResponseError::badRequest('parameter id is not an integer');
    }

    switch($args['request'] -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::KIOSK, $args['user']);
            return getBooking($args);
        case 'PUT':
            Validate::authorization(Constant::USER, $args['user']);
            return updateBooking($args);
        case 'DELETE':
            Validate::authorization(Constant::USER, $args['user']);
            return deleteBooking($args);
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
function getBookings($args) {
    $db = $args['db'];
    $request = $args['request'];
    $data = $request -> getGetData();
    
    //Select sql statement based on role
    $sqlWhere = [];
    $prepareParams = [];
    if (Validate::authorization(Constant::ADMINISTRATOR, $args['user'], false)) {
        $sqlSelect = 
            'SELECT booking_id, resource_id, date_from, date_to, user_id, price
            FROM bookings';
    } elseif (Validate::authorization(Constant::KIOSK, $args['user'], false)) {
        $sqlSelect = 
            'SELECT resource_id, date_from, date_to, booking_id,
                CASE WHEN user_id = :userId THEN user_id ELSE NULL END AS user_id,
                CASE WHEN user_id = :userId THEN price ELSE NULL END AS price
            FROM bookings';
        $prepareParams['userId'] = $args['user'] -> getId();
    } else {
        return ResponseError::forbidden();
    }

    //Validate input params
    $pattern = [
        'userId' => [Validate::INT_POSITIVE],
        'resourceId' => [Validate::INT_POSITIVE],
        'dateFrom' => [Validate::DATETIME],
        'dateTo' => [Validate::DATETIME],
    ];
    $validatedData = Validate::inputArray($pattern, $data);
    if (!$validatedData['ok']) {
        return ResponseError::badRequest('', $validatedData['validationFailures']);
    }
    $validatedData = $validatedData['export'];

    //Validate resource id if provided
    if ($validatedData['resourceId'] !== null) {
        $resourceIdExists = $db -> itemExists(
            'SELECT resource_id
            FROM resources
            WHERE resource_id = :id',
            ['id' => $validatedData['resourceId']]
        );
        if (!$resourceIdExists) {
            return ResponseError::badRequest('resource does not exist');
        }

        $sqlWhere[] = 'resource_id = :resourceId';
        $prepareParams['resourceId'] = $validatedData['resourceId'];
    }
    
    //Validate user id if provided
    if ($validatedData['userId'] !== null) {
        if ($validatedData['userId'] !== $args['user'] -> getId()) {
            $userIdExists = $db -> itemExists(
                'SELECT user_id
                FROM users
                WHERE user_id = :id',
                ['id' => $validatedData['userId']]
            );
            if (!$userIdExists) {
                return ResponseError::badRequest('user does not exist');
            }
        }
        $sqlWhere[] = 'user_id = :userId';
        $prepareParams['userId'] = $validatedData['userId'];
    }

    //Set dateFrom
    if ($validatedData['dateFrom']) {
        $sqlWhere[] = 'date_to >= :dateFrom';
        $prepareParams['dateFrom'] = $validatedData['dateFrom'];
    }
    
    //set dateTo
    if ($validatedData['dateTo']) {
        $sqlWhere[] = 'date_from <= :dateTo';
        $prepareParams['dateTo'] = $validatedData['dateTo'];
    }
    
    //Build sql where
    if (count($sqlWhere) > 0) {
        $sqlWhere = 'WHERE ' . implode(' AND ', $sqlWhere);
    } else {
        $sqlWhere = '';
    }

    $response = $db -> query($sqlSelect . ' ' . $sqlWhere, 
        function ($row) {
            if (count($row) < 1) {
                return [];
            }
            return [
                'id' => $row['booking_id'],
                'resourceId' => $row['resource_id'],
                'dateFrom' => (new DateTime($row['date_from'])) -> format(DateTime::ATOM),
                'dateTo' => (new DateTime($row['date_to'])) -> format(DateTime::ATOM),
                'userId' => $row['user_id'],
                'price' => $row['price']
            ];
        },
        $prepareParams,
        [DB::ALWAYS_ARRAY]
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
function getBooking($args) {
    $db = $args['db'];
    $bookingId = $args['params']['id'];

    $prepareParams = [];
    if (Validate::authorization(Constant::ADMINISTRATOR, $args['user'], false)) {
        $sqlSelect = 
            'SELECT booking_id, resource_id, date_from, date_to, user_id, price
            FROM bookings';
    } elseif(Validate::authorization(Constant::KIOSK, $args['user'], false)) {
        $sqlSelect = 
            'SELECT booking_id, resource_id, date_from, date_to, 
                CASE WHEN user_id = :userId THEN user_id ELSE NULL END AS user_id,
                CASE WHEN user_id = :userId THEN price ELSE NULL END AS price
            FROM bookings';
        $prepareParams['userId'] = $args['user'] -> getId();
    } else {
        return ResponseError::forbidden();
    }

    //Validate booking id
    $isBookingId = $db -> itemExists(
        'SELECT booking_id
        FROM bookings
        WHERE booking_id = :id',
        ['id' => $bookingId]
    );
    if (!$isBookingId) {
        return ResponseError::badRequest('booking does not exist');
    }
    $prepareParams['bookingId'] = $bookingId;

    $response = $db -> query($sqlSelect . ' WHERE booking_id = :bookingId', 
    function ($row) {
        return [
            'id' => $row['booking_id'],
            'resourceId' => $row['resource_id'],
            'dateFrom' => (new DateTime($row['date_from'])) -> format(DateTime::ATOM),
            'dateTo' => (new DateTime($row['date_to'])) -> format(DateTime::ATOM),
            'userId' => $row['user_id'],
            'price' => $row['price']
        ];
    },
    $prepareParams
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
function newBooking($args) {
    $request = $args['request'];
    $data = $request -> getPostData();
    $db = $args['db'];

    $pattern = [
        'userId' => [Validate::INT_POSITIVE],
        'resourceId' => [Validate::INT_POSITIVE, Validate::REQUIRED],
        'dateFrom' => [Validate::DATETIME, Validate::REQUIRED],
        'dateTo' => [Validate::DATETIME, Validate::REQUIRED]
    ];

    $validatedData = validateBooking($args, $data, $db, $pattern);

    //insert booking
    $err = $db -> try(
        'INSERT INTO bookings (user_id, resource_id, date_from, date_to, price)
        VALUES (:userId, :resourceId, :dateFrom, :dateTo, (
            SELECT price
            FROM resources
            WHERE resource_id = :resourceId
        ))',
        $validatedData
    );
    if ($err !== true) {
        throw $err;
        return ResponseError::internalError();
    }

    $response = new stdClass();
    $response -> id = $db -> db -> lastInsertId();
    $response -> message = 'Booking created successfully';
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
function updateBooking($args) {
    $request = $args['request'];
    $data = $request -> getPutData();
    $db = $args['db'];
    
    $pattern = [
        'bookingId' => [Validate::INT_POSITIVE, Validate::REQUIRED],
        'userId' => [Validate::INT_POSITIVE],
        'dateFrom' => [Validate::DATETIME],
        'dateTo' => [Validate::DATETIME],
    ];

    $validatedData = validateBooking($args, [...$data, 'bookingId' => $args['params']['id']], $db, $pattern);
    
    $err = $db -> try(
        'UPDATE bookings
        SET date_from = :dateFrom, date_to = :dateTo
        WHERE booking_id = :id',
        [
            'id' => $validatedData['bookingId'],
            'dateFrom' => $validatedData['dateFrom'],
            'dateTo' => $validatedData['dateTo']
        ]
    );
    if ($err !== true) {
        throw $err;
        return ResponseError::internalError();
    }

    $response = new stdClass();
    $response -> message = 'Booking updated successfully';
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
function validateBooking($args, $data, $db, $pattern) {
    $validatedData = Validate::inputArray($pattern, $data);

    if (!$validatedData['ok']) {
        return ResponseError::badRequest('', $validatedData['validationFailures']);
    }

    $validatedData = $validatedData['export'];

    //Do not allow user to change or book
    if (!Validate::authorization(Constant::ADMINISTRATOR, $args['user'], false)) {

    }

    //Check userId
    if (Validate::authorization(Constant::ADMINISTRATOR, $args['user'], false) && $validatedData['userId']) {
        if (!$db -> itemExists(
            'SELECT user_id
            FROM users
            WHERE user_id = :id',
            ['id' => $validatedData['userId']]
        )) {
            return ResponseError::badRequest('User does not exist');
        }
    } else {
        $validatedData['userId'] = $args['user'] -> getId();
    }

    //check if resource exists
    if (isset($validatedData['resourceId'])) {
        if (!$db -> itemExists(
            'SELECT resource_id
            FROM resources
            WHERE resource_id = :id',
            ['id' => $validatedData['resourceId']]
        )) {
            ResponseError::badRequest('resource does not exist');
        }
    }

    //Check if booking exists
    if (isset($validatedData['bookingId'])) {
        $validatedData['resourceId'] = $db -> query(
            'SELECT resource_id
            FROM bookings
            WHERE booking_id = :id',
            function ($row) {
                return [
                    'resourceId' => $row['resource_id'],
                ];
            },
            ['id' => $validatedData['bookingId']]
        )['resourceId'];
        if (!is_int($validatedData['resourceId'])) {
            return ResponseError::badRequest('booking could not be found');
        }
        $bookingIdSql = ' AND booking_id != :bookingId';
        $bookingIdParam = ['bookingId' => $validatedData['bookingId']];
    } else {
        $bookingIdParam = [];
        $bookingIdSql = '';
    }

    //get resource
    $resource = $db -> query(
        'SELECT min_booking_time, max_booking_time, booking_interval, booking_limit
        FROM resources
        WHERE resource_id = :id',
        function ($row) {
            return [
                'bookingTimeMin' => Functions::timeToSec($row['min_booking_time']),
                'bookingTimeMax' => Functions::timeToSec($row['max_booking_time']),
                'bookingInterval' => Functions::timeToSec($row['booking_interval']),
                'maxBookings' => $row['booking_limit']
            ];
        },
        ['id' => $validatedData['resourceId']]
    );


    //check if booking time is valid
    if (!isset($validatedData['dateFrom'])) {
        $getDateSql = 'date_from';
    }
    if (!isset($validatedData['dateTo'])) {
        $getDateSql = 'date_to';
    }
    if (isset($getDateSql)) {
        $booking = $db -> query(
            "SELECT {implode('', $getDateSql)}
            FROM bookings
            WHERE booking_id = :id",
            function ($row) {
                if (isset($row['date_from'])) {
                    return ['dateFrom' => $row['date_from']];
                } else {
                    return ['dateTo' => $row['date_to']];
                };
            },
            ['id' => $validatedData['bookingId']]
        );
    }
    
    $dateFrom = new DateTimeImmutable($validatedData['dateFrom'] ?? $booking['dateFrom'] , new DateTimeZone('UTC'));
    $dateTo = new DateTimeImmutable($validatedData['dateTo'] ?? $booking['dateTo'], new DateTimeZone('UTC'));

    $bookingErrors = [];

    //Date to is smaler than date from
    if ($dateTo < $dateFrom) {
        return ResponseError::badRequest('dateTo is earlier than dateFrom');
    }

    //Booking is to short
    if (($dateTo -> getTimestamp() - $dateFrom -> getTimestamp()) < $resource['bookingTimeMin']) {
        $bookingErrors[] = 'toShort';
    }

    //Booking is to long
    if (($dateTo -> getTimestamp() - $dateFrom -> getTimestamp()) > $resource['bookingTimeMax']) {
        $bookingErrors[] = 'toLong';
    }

    //Booking intervall not followed
    if (($dateTo -> getTimestamp() - $dateFrom -> getTimestamp()) % $resource['bookingInterval'] !== 0) {
        $bookingErrors[] = 'interval';
    }

    //Booking already exists on date
    if ($db -> itemExists(
        'SELECT booking_id
        FROM bookings
        WHERE date_to > :dateFrom AND date_from < :dateTo
        AND resource_id = :resourceId' . $bookingIdSql,
        [
            'dateFrom' => $dateFrom -> format(DateTime::ATOM), 
            'dateTo' => $dateTo -> format(DateTime::ATOM), 
            'resourceId' => $validatedData['resourceId'],
            ...$bookingIdParam
        ]
    )) {
        $bookingErrors[] = 'booked';
    }

    //more than max bookings
    if (!isset($validatedData['bookingId'])) {
        $maxBookingDateFrom = DateTime::createFromImmutable($dateFrom);
        $maxBookingDateFrom -> modify('-1 week'); //May want to change later
    
        $bookingAmount = $db -> query(
            'SELECT COUNT(booking_id) AS bookings
            FROM bookings
            WHERE user_id = :userId
            AND resource_id = :resourceId
            AND date_to > :dateFrom',
            function ($row) {
                return $row['bookings'];
            },
            [
                'userId' => $validatedData['userId'],
                'resourceId' => $validatedData['resourceId'],
                'dateFrom' => $maxBookingDateFrom -> format(DateTime::ATOM)
            ]
        );
    
        if (($resource['maxBookings'] !== null) && $bookingAmount+1 > $resource['maxBookings']) {
            $bookingErrors[] = 'toMany';  
        }
    }

    //Booking to close to another booking
    $closeDateFrom = DateTime::createFromImmutable($dateFrom);
    $closeDateFrom -> modify('-' . $resource['bookingTimeMin'] . ' seconds');
    $closeDateTo = DateTime::createFromImmutable($dateTo);
    $closeDateTo -> modify('+' . $resource['bookingTimeMin'] . ' seconds');

    if ($db -> itemExists(
        'SELECT booking_id
        FROM bookings
        WHERE date_to > :closeDateFrom AND date_from < :closeDateTo
        AND resource_id = :resourceId
        AND NOT (date_from IN (:dateFrom, :dateTo) OR date_to IN (:dateFrom, :dateTo))' . $bookingIdSql,
        [
            'dateFrom' => $dateFrom -> format(DateTime::ATOM),
            'dateTo' => $dateTo -> format(DateTime::ATOM),
            'closeDateFrom' => $closeDateFrom -> format(DateTime::ATOM),
            'closeDateTo' => $closeDateTo -> format(DateTime::ATOM),
            'resourceId' => $validatedData['resourceId'],
            ...$bookingIdParam
        ]
    )) {
        $bookingErrors[] = 'toClose';
    }

    //Send bad request if any errors
    if (count($bookingErrors) > 0) {
        return ResponseError::badRequest('could not book', $bookingErrors);
    }

    return $validatedData;
}

/**
 * @param array{
 *     params: array,
 *     user: User,
 *     request: Request,
 *     db: DB
 * } $args
 */
function deleteBooking($args) {
    $db = $args['db'];

    $pattern = [
        'bookingId' => [Validate::INT_POSITIVE, Validate::REQUIRED],
    ];
    $validatedData = Validate::inputArray($pattern, ['bookingId' => $args['params']['id']]);
    if (!$validatedData['ok']) {
        return ResponseError::badRequest('', $validatedData['validationFailures']);
    }
    $validatedData = $validatedData['export'];
    
    if (!Validate::authorization(Constant::ADMINISTRATOR, $args['user'], false)) {
        $userSql = ' AND user_id = :userId';
        $userParams = ['userId' => $args['user'] -> getId()];
    } else {
        $userSql = '';
        $userParams = [];
    }

    //verify that booking exists
    if (!$db -> itemExists(
        'SELECT booking_id
        FROM bookings
        WHERE booking_id = :id' . $userSql,
        ['id' => $validatedData['bookingId'], ...$userParams]
    )) {
        return ResponseError::badRequest('booking does not exist');
    }

    $err = $db -> try(
        'DELETE FROM bookings
        WHERE booking_id = :id',
        ['id' => $validatedData['bookingId']]
    );
    if ($err !== true) {
        throw $err;
        return ResponseError::internalError();
    }

    return new Response([], 204);
}