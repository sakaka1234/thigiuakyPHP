<?php
class Database{
    private static $dsn ='mysql:host=localhost;dbname=quanlysinhvien';
    private static $username='root';
    private static $password = '';
    private static $con = null;
    public function __construct(){
        self::db_connect();
    }
    public static function db_connect(){
        try{
            self::$con = is_null(self::$con) ? new PDO(self::$dsn,self::$username,self::$password) : self::$con;
            self::$con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
        }catch(PDOException $e){
            $error_massage = $e->getMessage();
            include_once('../../errors/database_error.php');
        }
    }

    public static function db_disconnect(){
        self::$con = null;
    }

    public function __destruct(){
        self::db_disconnect();
    }

    public static function db_execute($sql = '', $params = []){
        if(!is_null(self::$con)){
            $result = self::$con->prepare($sql);
            $result->execute($params);
            if($result->rowCount() > 0){
                $result->closeCursor();
                return true;
            }
        }
        return false;
    }

    public static function db_get_list($sql = ''){
        if(!is_null(self::$con)){
            $result = self::$con->prepare($sql);
            $result->execute();
            if($result->rowCount() > 0){
                $rows = $result->fetchAll();
                $result->closeCursor();
                return $rows;
            }
        }
        return false;
    }

    public static function db_get_list_condition($sql = '',$params =[]){
        if(!is_null(self::$con)){
            $result = self::$con->prepare($sql);
            $result->execute($params);
            if($result->rowCount() > 0){
                $rows = $result->fetchAll();
                $result->closeCursor();
                return $rows;
            }
        }
        return false;
    }

    public static function db_get_row($sql = '', $params = []){
        if(!is_null(self::$con)){
            $result = self::$con->prepare($sql);
            $result->execute($params);
            if($result->rowCount() > 0){
                $rows = $result->fetch();
                $result->closeCursor();
                return $rows;
            }
        }
        return false;
    }

    public static function db_min_id($id,$table){
        if(is_null(self::$con)) return false;
        $count = 1;
        $sql = "select min($id) from $table";
        $result = self::$con->prepare($sql);
        $result->execute();
        $count = $result->fetch() ? $result->rowCount > 0 : 1;
        $result->closeCursor();
        return $count[0];
    }

    public static function db_num_rows($sql = ''){
        if(is_null(self::$con)) return false;
        $result = self::$con->prepare($sql);
        $result->execute();
        $count = $result->rowCount();
        $result->closeCursor();
        return $count;
    }
}
?>