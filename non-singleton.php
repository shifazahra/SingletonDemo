<?php
class DatabaseConnection
{
    public function __construct() {}

    public function connect()
    {
        echo "New Database Instance is Created<br>";

        $connection = new PDO("mysql:host=localhost;dbname=singleton", "root", "");

        return $connection;
    }
}

$conn1 = (new DatabaseConnection())->connect();
var_dump($conn1);
echo "<br><br>";

$conn2 = (new DatabaseConnection())->connect();
var_dump($conn2);
echo "<br><br>";

$conn3 = (new DatabaseConnection())->connect();
var_dump($conn3);
echo "<br><br>";

$conn4 = (new DatabaseConnection())->connect();
var_dump($conn4);

?>