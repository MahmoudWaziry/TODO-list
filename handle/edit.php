<?php
require_once '../App.php';
//check if id exist
if ($requestObj->check($requestObj->post('submit')) && $requestObj->check($requestObj->get('id'))) {
    $id = $requestObj->get('id');
    if ($noteObj->getOne($id)) {
        //2-get data
        $title = $requestObj->post('title');
        //3-validation
        $validationObj->rules('title', $title, ['required', 'str']);
        //insert
        if (empty($validationObj->errors)) {
            if ($noteObj->update($id, $title, 'title')) {
                $success['update'] = 'note updated successfully';
                $sessionObj->set('success', $success);
                $sessionObj->remove('errors');
                $requestObj->redirect('../index.php');
            } else {
                $errors = $sessionObj->get('errors');
                $errors['update'] = 'error while updating note';
                $sessionObj->set('errors', $errors);
                $requestObj->redirect('../edit.php?id='.$id);
            }
        } else {
            $sessionObj->set('errors', $validationObj->errors);
            $errors = $sessionObj->get('errors');
            $requestObj->redirect('../edit.php?id='.$id);
        }
    } else {
        $errors['update'] = "the note not exist";
        $sessionObj->set('errors', $errors);
        $requestObj->redirect('../index.php');
    }
} else {
    $requestObj->redirect('../edit.php');
}
