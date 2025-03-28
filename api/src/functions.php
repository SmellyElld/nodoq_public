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

    static function handleCors(): void {
        if(count(Settings::CORS_ALLOWED_ORIGINS) > 0) {
            if(count(Settings::CORS_ALLOWED_ORIGINS) === 1 && Settings::CORS_ALLOWED_ORIGINS === '*') {
                header('Access-Control-Allow-Origin: *');
            } elseif (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], Settings::CORS_ALLOWED_ORIGINS)) {
                header("Access-Control-Allow-Origin: " . $_SERVER['HTTP_ORIGIN']);
            }
            header("Access-Control-Allow-Credentials:" . (Settings::CORS_ALLOW_CREDENTIALS ? 'true' : 'false'));
            header("Access-Control-Allow-Methods:" . implode(', ', Settings::CORS_ALLOWED_METHODS));
            header("Access-Control-Allow-Headers:" . implode(', ', Settings::CORS_ALLOWED_HEADERS));
        }
    }
}