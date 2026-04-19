<?php
require_once '../App.php';
//1-check has request
if ($requestObj->check($requestObj->post('submit'))) {

    //2-get data
       $title = $requestObj->post('title');
        $planned_date = $requestObj->post('planned_date');
        //3-validation
        $validationObj->rules('title', $title, ['required', 'str']);
        $validationObj->rules('planned_date', $planned_date, ['required']);
    //insert
    if (empty($validationObj->errors)) {
        if ($noteObj->add($title, $planned_date)) {
            $success['add']='note added successfully';
            $sessionObj->set('success', $success);
            $requestObj->redirect('../index.php');
        } else {
            $errors = $sessionObj->get('errors');
            $errors['note'] = 'error while adding note';
            $sessionObj->set('errors', $errors);
            $requestObj->redirect('../index.php');
        }
    } else {
        $sessionObj->set('errors', $validationObj->errors);
        $errors = $sessionObj->get('errors');
        $requestObj->redirect('../index.php');
    }
} else {

    $requestObj->redirect('../index.php');
}
