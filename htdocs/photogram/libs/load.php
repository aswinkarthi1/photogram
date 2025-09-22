<?php

include_once 'includes/session.class.php';
// include_once 'includes/mic.class.php';
include_once 'includes/user.class.php';
include_once 'includes/database.class.php';
include_once 'includes/usersession.class.php';

global $__site_config;

$__site_config = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/../photogramconfig.json'); //change this path if you run this code on another device or another server 
// $test =  $_SERVER['DOCUMENT_ROOT'].'/../photogramconfig.json';
// print ($test);
session_start();

function get_config($key,$default=null) {

    global $__site_config;
    $array = json_decode($__site_config,true);
    if(isset($array[$key])) {
        return $array[$key];
    } else {
        return null;
    }    
}
  
function load_template($name){

    include $_SERVER['DOCUMENT_ROOT']."/photogram/_templates/$name.php"; //not com
}

function validate_credentials($email, $password)
{
    if ($email == "sibi@selfmade.ninja" and $password == "password") {
        return true;
    } else {
    return false;
    }
}



?> 
