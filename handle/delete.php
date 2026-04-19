<?php
require_once '../App.php';
//check if id exist
if ($requestObj->check($requestObj->get('id'))) {
    $id = $requestObj->get('id');
    if ($noteObj->getOne($id)) {
        if ($noteObj->delete($id)) {
            $success['delete'] = 'note deleted successfully';
            $sessionObj->set('success', $success);
            $requestObj->redirect("../index.php");
        } else {

            $errors['delete'] = "error while delete the note";
            $sessionObj->set('errors', $errors);
            $requestObj->redirect("../index.php");
        }
    } else {
        $errors['delete'] = "the note not exist";
        $sessionObj->set('errors', $errors);
        $requestObj->redirect('../index.php');
    }
} else {
    $requestObj->redirect('../index.php');
}
