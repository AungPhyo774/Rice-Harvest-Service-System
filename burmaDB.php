<?php 
class Database{
    private static $connection;
    public static function getConnection()
    {
       if(self::$connection===null)
       {
        $serverName="localhost";
        $userName="root";
        $password="";
        $dbName="bruma";
        self::$connection=new mysqli($serverName,$userName,$password,$dbName);
        if(self::$connection->connect_error)
        {
            die("connection failed".self::$connection->connect_error);
        }
       }
      return    self::$connection;
    }
    public static function isChecked()
    {
        return  self::$connection ? true :false;
    }
}


?>

