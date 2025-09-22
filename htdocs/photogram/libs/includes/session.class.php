<?php

class session
{
    public static function start()
    {
        session_start();
    }

    public static function upset()
    {
        session_upset();
    }

    public static function destroy()
    {
        session_destroy();
    }

    public static function set($key,$value)
    {
        $_SESSION[$key] = $value;
    }

    public static function delete($key)
    {
        upset($_SESSION[$key]);
    }

    public static function isset($key)
    {
        return isset($_SESSION[$key]);
    }

    public static function get($key, $defult=false)
    {
        if(session::isset($key)){
            return $_SESSION[$key];
        }
    }



}
