<?php
require_once 'validationInterface.php';
class Required implements validation{
    public function validate($key,$value){
        if(empty($value)){
            return "the $key is required";
        }
    }
}