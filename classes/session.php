<?php
class session{
    public function __construct()
    {
        session_start();
    }
    public function set($key,$value){
    
return $_SESSION[$key]=$value;
    }
    public function get($key,$assoc=false){
        if($assoc){
            return $_SESSION[$key][$assoc]??false;
        }else{
        return $_SESSION[$key]??false;

        }
    }
    public function check($key){
        return isset($_SESSION[$key])? true : false;
    }
    
    public function remove($key){
        unset($_SESSION[$key]);
    }
    }