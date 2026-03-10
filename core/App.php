<?php
class App
{
    protected static $datas = [];
    public static function bind($key, $value)
    {
        return static::$datas[$key] = $value;
    }
    public static function get($key)
    {
        return self::$datas[$key];
    }
}
