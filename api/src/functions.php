<?php
declare (strict_types = 1);


class Functions {

    /**
     * Converts time in format HH:MM:SS to seconds
     * @param string $time in format HH:MM:SS
     * @return int time in seconds
     */
    static function timeToSec(string $time): int{
        if (!Validate::time($time)) {
            throw new ErrorException('Time must be in format HH:MM:SS');
        }

        $timeArr = explode(':', $time);
        return $timeArr[0] * 3600 + $timeArr[1] * 60 + $timeArr[2];
    }
}