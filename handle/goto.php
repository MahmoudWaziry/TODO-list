<?php
require_once '../App.php';
if($requestObj->check('id') && $requestObj->check('status')){
    $id=$requestObj->get('id');
    $status=$requestObj->get('status');
    $note=$noteObj->getOne($id);
    if($note){
        $result=$noteObj->update($id,$status,"status");
        if($result){
            $success['update_status']="note status updated successfully";
            $sessionObj->set('success',$success);
        }else{
            $errors['update_status']="error while updating the note status";
            $sessionObj->set('errors',$errors);
        }
        header('location: ../index.php');
    }else{
           $errors['update_status'] = "the note not exist";
        $sessionObj->set('errors', $errors);
        header('location: ../index.php');
    }

}else{
    header('location: ../index.php');
}
