<?php

class note
{
   private $conn;
   public function __construct()
   {
      $this->conn = new PDO("mysql:host=localhost;port=3306;dbname=todolist", "root", "");
   }
   public function getAll()
   {
      $result = $this->conn->query("select * from notes");
      $notes = $result->fetchAll(PDO::FETCH_ASSOC);
      if (count($notes) > 0) {
         return $notes;
      } else {
         return false;
      }
   }
   public function getOne($id)
   {
      $result = $this->conn->prepare("select * from notes where id=:id"); 
      $result->bindParam(":id", $id, PDO::PARAM_INT);
      $result->execute();
      //don't use fetch if we use count because if no data fetch return null and count give error
      $note = $result->fetchALL(PDO::FETCH_ASSOC); 
     if ( count($note) > 0) {// can check with if($note) or if(!empty($note)) 
         return $note;
      } else {
         return false;
      }
   }
   public function getWithCond($status)
   {
      $result = $this->conn->prepare("select * from notes where status=:status"); // 
      $result->bindParam(":status", $status, PDO::PARAM_STR);
      $result->execute();
      $notes = $result->fetchAll(PDO::FETCH_ASSOC);
      if (count($notes) > 0) {
         return $notes;
      } else {
         return false;
      }
   }
   public function add($title, $planned_date)
   {
      $result = $this->conn->prepare("insert into notes (`title`, `planned_date`) values (:title,:planned_date)");
      $result->bindParam(":title", $title, PDO::PARAM_STR);
      $result->bindParam(":planned_date", $planned_date, PDO::PARAM_STR_CHAR);
      if ($result->execute()) {
         return true;
      } else {
         return false;
      }
   }
   public function update($id, $value, $col)
   {
      if ($col == 'title') {
         $result = $this->conn->prepare("update notes set `title`=:title where id=:id");
         $result->bindParam(":title", $value, PDO::PARAM_STR);
         $result->bindParam(":id", $id, PDO::PARAM_INT);
          $result->execute();
      } elseif ($col = 'status') {
         $result = $this->conn->prepare("update notes set `status`=:status where id=:id");
         $result->bindParam(":status", $value, PDO::PARAM_STR);
         $result->bindParam(":id", $id, PDO::PARAM_INT);
         $result->execute();
      }

      if ($result->execute()) {
         return true;
      } else {
         return false;
      }
   }
   public function delete($id)
   {
      $result = $this->conn->prepare("delete from notes where id=:id");
      $result->bindParam(":id", $id, PDO::PARAM_INT);
      $result->execute();
      if ($result->execute()) {
         return true;
      } else {
         return false;
      }
   }
}
