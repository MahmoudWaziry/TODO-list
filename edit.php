<?php
require_once 'inc/header.php';
require_once 'App.php';
?>
<?php
if ($requestObj->check($requestObj->get('id'))) {
    $id = $requestObj->get('id');
    $note=$noteObj->getOne($id);  
    if (!$note) {
        $errors['note'] = "note not found";
        $sessionObj->set('errors', $errors);
     $requestObj->redirect('index.php');
    }
} else {
    //redirect to 404 or index.php
    $requestObj->redirect('index.php');
}
    

?>

<body class="container w-50 mt-5">
    <form action="handle/edit.php?id=<?= $id ?>" method="post">
        <p class=" d-block text-success " id="notifcation"><?= $sessionObj->get('success', 'add') ?> </p>
        <p class=" d-block text-danger " id="notifcation"><?= $sessionObj->get('errors', 'note') ?> </p>
        <textarea type="text" class="form-control" name="title" id="" placeholder="enter your note here"><?=$note?$note[0]['title']:""?></textarea>
        <p class=" d-block text-danger " id="notifcation"><?= $sessionObj->get('errors', 'title') ?> </p>
        <div class="text-center">
       <button type="submit" name="submit" class="form-control text-white bg-info mt-3 ">Update</button>
        </div>
    </form>
    <?php
$sessionObj->remove('errors');
$sessionObj->remove('success');
?>
</body>

</html>