<?php

/**
 * Created by PhpStorm.
 * User: admin
 * Date: 07.02.2017
 * Time: 12:45
 */
class DB
{
    private $db;
    private static $inst = null;

    /**
     * DB constructor.
     */
    private function DB(){
//        $mysqli = mysqli_connect("127.0.0.1","root","","translation");
        $mysqli = mysqli_connect("localhost","natafrj5_promt24","u2dnZCi%BG%g","natafrj5_promt24");
        if ($mysqli->connect_errno) {
            var_dump($mysqli->connect_errno);
            exit();
        }
        $mysqli->query("SET NAMES UTF8");
        $mysqli->query("SET CHARSET SET UTF8");

        $this->db = $mysqli;
    }

    /**
     * @return DB|null
     */
    public static function conn() {
        if (self::$inst==null) {
            self::$inst = new DB;
        }
        return self::$inst;
    }

    /**
     * @param $query
     * @return bool|mysqli_result
     */
    public function INSERT($query) {
        $result = $this->db->query($query);
        return $result;
    }

    /**
     * @param $query
     * @return bool|mysqli_result
     */
    public function DELETE($query) {
        $result = $this->db->query($query);
        return $result;
    }

    /**
     * @param $query
     * @return bool|mysqli_result
     */
    public function UPDATE($query) {
        $result = $this->db->query($query);
        return $result;
    }

    /**
     * @param $query
     * @return array|bool
     */
    public function SELECT($query) {
        $results = $this->db->query($query);
        if ($results->num_rows != 0) {
            $arr = array();
            while ($row = mysqli_fetch_array($results)) {
                $arr[] = $row;
            }
            return $arr;
        }
        else return false;
    }
}