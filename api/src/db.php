<?php
declare (strict_types = 1);

class DB {
    public PDO $db;

    const DSN = Settings::DSN;
    const USER = Settings::DB_USER;
    const PWD = Settings::DB_PWD;
    const ALWAYS_ARRAY = 1;

    function __construct() {
        $this -> db = new PDO($this::DSN, $this::USER, $this::PWD);
    }

    function query(string $sql, callable $cb, array $params = [], array $options = []) {
        $stmt = $this -> db -> prepare($sql);
        $stmt -> execute($params);
        $return = [];
        $res = $stmt -> fetchAll();
        if (count($res) <= 1 && !in_array($this::ALWAYS_ARRAY, $options)) {
            if (isset($res[0])) {
                $return = $cb($res[0]);
            } else {
                $return = [];
            }
        } else {
            foreach ($res as $col) {
                $return[] = $cb($col);
            }
        }
        return $return;
    }
    /**
     * Method for trying if the query is valid
     * @return True if query is valid. For example if an insert statment worked
     * @return PDOExeption on failure
     */
    function try(string $sql, array $params) {
        try {
            $stmt = $this -> db -> prepare($sql);
            $stmt -> execute($params);
        } catch (PDOException $err) {
            return $err;
        }
        return true;
    }

    function itemExists(string $sql, array $params) {
        $stmt = $this -> db -> prepare($sql);
        $stmt -> execute($params);
        if ($stmt -> rowCount() > 0) {
            return True;
        }
        return false;
    }
}
?>