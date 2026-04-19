<?php
class request{
    public function get($key){
return $_GET[$key];
    }
       public function post($key){
return $_POST[$key];
    }
    public function check($key){
      return  isset($key)? true:false;
    }
    public function redirect($path){
        header("location:$path");
    }
}