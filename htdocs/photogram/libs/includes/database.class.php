<?php

class Database 
{
    public static $conn = null;

    public static function getconnection()
    {
        if(Database::$conn == null){
            $servername = "mysql.selfmade.ninja:3306";
            $username = "aswin";
            $password = "@#Aswinkarthi132";
            $dbname = "aswin_aswin";
            // Create connection
            
            // Check connection
            try{
                $conn =  new mysqli($servername,$username,$password,$dbname);
            }catch(Exception $e){
                echo $e->getMessage();
                // return $e->getMessage();
            }
            Database::$conn = $conn;
            return Database::$conn;
            
        } else {
            return Database::$conn;
        }
    }    

}
