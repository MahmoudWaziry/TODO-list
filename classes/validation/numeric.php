<?php
require_once 'validationInterface.php';
class numeric implements validation{
    public function validate($key,$value){
        if(!is_numeric($value)){
            return "the $key must be number";
        }
    }
}