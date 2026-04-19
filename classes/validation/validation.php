<?php
require_once 'numeric.php';
require_once 'str.php';
require_once 'required.php';

class validator
{
    public $errors=[];
    public function makeValidation($key, $value, $obj)
    {
      return  $obj->validate($key, $value);
    }
    public function rules($key,$value,$rules){
        foreach($rules as $rule){
           if(empty($error)){
             if($rule=='required'){
             $error=  $this->makeValidation($key,$value,new Required );
            } elseif($rule=='str'){
             $error=   $this->makeValidation($key,$value,new str );
            } elseif($rule=='numeric'){
             $error=   $this->makeValidation($key,$value,new numeric );
            }
           }
        }
        if($error){
             $this->errors[$key]=$error;
        }

    }
}
