<?php
class Database {
    private $connection;

    public function __construct() {
        $this->connection = new PDO('sqlite:/home/yk/myDatabase.db');
    }

    public function getLastInsertId() {
        return $this->connection->lastInsertId();
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
?>
