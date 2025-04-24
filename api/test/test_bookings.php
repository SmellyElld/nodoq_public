<?php
declare (strict_types = 1);
/** @var Test $test */

//Start transaction

//Create resource for testing


//---------------New Booking---------------


//create booking

//fail to book, bad resourceId

//fail to book, bad userId

//user cannot book for other user

//Admin can book for other user

//fail to book, bad dates

//fail to book, dateFrom after dateTo

//fail to book, toLong

//fail to book, toShort

//fail to book, toMany

//fail to book, booked

//fail to book, toClose

//fail to book, interval

//fail to book for user, time is in past


//---------------Update Booking---------------


//create booking

//fail to book, bad resourceId

//fail to book, bad userId

//user cannot book for other user

//Admin can book for other user

//fail to book, bad dates

//fail to book, dateFrom after dateTo

//fail to book, toLong

//fail to book, toShort

//fail to book, toMany

//fail to book, booked

//fail to book, toClose

//fail to book, interval

//fail to book for user, time is in past


//---------------Get Bookings---------------


//get bookings

//check correct bookings are returned with dates

//check correct bookings are returned witing resourceId

//check correct bookings are returned with userId

//fail getting bookings with bad resourceId

//fail when dateFrom is after dateTo

//fail when dates are invalid



//get booking


//---------------Delete booking---------------


//delete booking

//user fail to delete old booking

//fail to delete non existant booking

//fail to delete other users booking when user
?>