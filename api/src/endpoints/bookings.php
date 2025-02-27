<?php
declare (strict_types = 1);


function bookings($args){
    switch((new Request) -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::USER, $args['user']);
            getBookings($args);
            break;
        case 'POST':
            Validate::authorization(Constant::USER, $args['user']);
            newBooking($args);
            break;
        default:
            ResponseError::methodNotAllowed();
    }
}

function bookingsId($args) {
    switch((new Request) -> getMethod()) {
        case 'GET':
            Validate::authorization(Constant::KIOSK, $args['user']);
            getBooking($args);
            break;
        case 'PUT':
            Validate::authorization(Constant::USER, $args['user']);
            updateBooking($args);
            break;
        case 'DELETE':
            Validate::authorization(Constant::USER, $args['user']);
            deleteBooking($args);
            break;
        default:
            ResponseError::methodNotAllowed();
    }
}


function getBookings($args) {
    Validate::authorization(Constant::USER, $args['user']);
    $db = new DB();
    
    //Select sql statement based on 
    //if (Validate::authorization(Constant::USER, $args['user'], false)) {
    if (true) {
        $sqlSelect = 
            'SELECT resource_id, date_from, date_to, 
                CASE WHEN user_id = :id THEN user_id ELSE NULL END AS user_id,
                CASE WHEN user_id = :id THEN price ELSE NULL END AS price,
                CASE WHEN user_id = :id THEN booking_id ELSE NULL END AS booking_id
            FROM bookings';
        $prepareParams = ['id' => $args['user'] -> getId()];
    }
    //if (Validate::authorization(Constant::ADMINISTRATOR, $args['user'], false)) {
    if (false) {
        $sqlSelect = 
            'SELECT booking_id, resource_id, date_from, date_to, user_id, price
            FROM bookings';
        $prepareParams = [];
    }
    
    $response = $db -> query($sqlSelect, 
        function ($row) {
            return [
                'id' => $row['booking_id'],
                'resourceId' => $row['resource_id'],
                'dateFrom' => $row['date_from'],
                'dateTo' => $row['date_to'],
                'userId' => $row['user_id'],
                'price' => $row['price']
            ];
        },
        $prepareParams
    );

    new Response($response);
}