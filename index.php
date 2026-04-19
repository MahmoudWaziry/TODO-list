<?php
require_once 'inc/header.php';
require_once 'App.php';
?>

<body>

    <div class="container my-3 ">
        <div class="row d-flex justify-content-center">

            <div class="container mb-5 d-flex justify-content-center">
                <div class="col-md-4">
                    <form action="handle/addToDo.php" method="post">
                        <p class=" d-block text-success " id="notifcation"><?= $sessionObj->get('success', 'add') ?> </p>
                        <p class=" d-block text-success " id="notifcation"><?= $sessionObj->get('success', 'update_status') ?> </p>
                        <p class=" d-block text-success " id="notifcation"><?= $sessionObj->get('success', 'update') ?> </p>
                        <p class=" d-block text-danger " id="notifcation"><?= $sessionObj->get('errors', 'note') ?> </p>
                        <p class=" d-block text-success " id="notifcation"><?= $sessionObj->get('errors', 'update_status') ?> </p>
                        <textarea type="text" class="form-control" rows="3" name="title" id="" placeholder="enter your note here"></textarea>
                        <p class=" d-block text-danger " id="notifcation"><?= $sessionObj->get('errors', 'title') ?> </p>
                        <label for="startDate">Date</label>
                        <input id="startDate" name="planned_date" class="form-control" type="date" />
                        <p class=" d-block text-danger " id="notifcation"><?= $sessionObj->get('errors', 'planned_date') ?> </p>
                        <div class="text-center">
                            <button type="submit" name="submit" class="form-control text-white bg-info mt-3 ">Add To Do</button>
                        </div>
                    </form>
                </div>
            </div>


        </div>
        <div class="row d-flex justify-content-between">
            <!-- all -->
            <div class="col-md-3 ">
                <h4 class="text-white">All Notes</h4>
                <div class="m-2  py-3">
                    <div class="show-to-do">
                        <?php
                        $notes = $noteObj->getWithCond('all');
                        if ($notes) {

                            foreach ($notes as $note) { ?>
                                <div class="alert alert-info p-2">
                                    <h4><?= $note['title'] ?></h4>
                                    <h5><?= 'Planned_date:' . $note['planned_date'] ?></h5>
                                    <div class="d-flex justify-content-between mt-3">
                                        <a href="edit.php?id=<?= $note['id'] ?>" class="btn btn-info p-1 text-white">edit</a>
                                        <a href="handle/goto.php?id=<?= $note['id'] ?>&status=doing" class="btn btn-info p-1 text-white">doing</a>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <div class="item">
                                <div class="alert-info text-center ">
                                    empty to do
                                </div>
                            </div>
                            <?php } ?>;
                    </div>
                </div>

            </div>

            <!-- doing -->
            <div class="col-md-3 ">
                <h4 class="text-white">doing</h4>
                <div class="m-2  py-3">
                    <div class="show-to-do">
                        <?php
                        if ($noteObj->getWithCond('doing')) {
                            $notes = $noteObj->getWithCond('doing');
                            foreach ($notes as $note) { ?>
                                <div class="alert alert-info p-2">
                                    <h4><?= $note['title'] ?></h4>
                                    <h5><?= 'updated_at:' . $note['updated_at'] ?></h5>
                                    <div class="d-flex justify-content-between mt-3">
                                        <a href="handle/goto.php?id=<?= $note['id'] ?>&status=done" class="btn btn-info p-1 text-white">done</a>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <div class="item">
                                <div class="alert-info text-center ">
                                    empty to do
                                </div>
                            </div>
                            <?php } ?>;
                    </div>
                </div>

            </div>


            <!-- done -->
            <div class="col-md-3 text-align-center ">
                <h4 class="text-white ">done</h4>
                <p class=" d-block text-success " id="notifcation"><?= $sessionObj->get('success', 'delete') ?> </p>
                <p class=" d-block text-danger " id="notifcation"><?= $sessionObj->get('errors', 'delete') ?> </p>
                <div class="m-2  py-3">
                    <div class="show-to-do">
                        <?php
                        if ($noteObj->getWithCond('done')) {
                            $notes = $noteObj->getWithCond('done');
                            foreach ($notes as $note) { ?>
                                <div class="alert alert-info p-2">
                                    <a href="handle/delete.php?id=<?= $note['id'] ?>" onclick="confirm('are your sure')" class="remove-to-do text-dark d-flex justify-content-end "><i class="fa fa-close" style="font-size:16px;"></i></a>
                                    <h4><?= $note['title'] ?></h4>
                                    <h5><?= 'finished_at:' . $note['updated_at'] ?></h5>
                                    <div class="d-flex justify-content-between mt-3">

                                    </div>
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <div class="item">
                                <div class="alert-info text-center ">
                                    empty to do
                                </div>
                            </div>
                            <?php } ?>;
                    </div>
                </div>

            </div>
        </div>
    </div><?php
            $sessionObj->remove('errors');
            $sessionObj->remove('success');
            ?>
</body>


</html>