<?php
class DatabaseConnection
{

    private static $instance = null;

    private function __construct() {}

    public static function getInstance()
    {

        if (self::$instance == null) {
            self::$instance = new PDO("mysql:host=localhost;dbname=singleton", "root", "");

            echo "New Database Instance is Created<br>";
        }

        return self::$instance;
    }
}

$conn1 = DatabaseConnection::getInstance();
var_dump($conn1);
echo "<br><br>";

$conn2 = DatabaseConnection::getInstance();
var_dump($conn2);
echo "<br><br>";

$conn3 = DatabaseConnection::getInstance();
var_dump($conn3);
echo "<br><br>";

$conn4 = DatabaseConnection::getInstance();
var_dump($conn4);

?>