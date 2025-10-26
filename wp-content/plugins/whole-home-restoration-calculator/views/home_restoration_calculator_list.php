<?php
global $wpdb;
global $table_prefix;
?>

<link rel="stylesheet" href="<?php echo esc_url(plugins_url('../assets/css/bootstrap.min.css', __FILE__)); ?>">
<script src="<?php echo esc_url(plugins_url('../assets/js/sweetalert2.js', __FILE__)); ?>"></script>

<?php

// Home size start
if (isset($_POST['home_size_submit'])) {
    $tableName = $table_prefix . 'home_size';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="You have added successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}

if (isset($_POST['home_size_delete_id'])) {
    $id = $_REQUEST['home_size_delete_id'];
    $tableName = $table_prefix . 'home_size';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="deleted successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}
// kitchen size end

// Quality Level start
if (isset($_POST['quality_level_submit'])) {
    $tableName = $table_prefix . 'quality_level';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="You have added successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}

if (isset($_POST['quality_level_delete_id'])) {
    $id = $_REQUEST['quality_level_delete_id'];
    $tableName = $table_prefix . 'quality_level';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="deleted successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}
// Quality Level end


// Kitchen start
if (isset($_POST['kitchen_submit'])) {
    $tableName = $table_prefix . 'kitchen';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="You have added successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}

if (isset($_POST['kitchen_delete_id'])) {
    $id = $_REQUEST['kitchen_delete_id'];
    $tableName = $table_prefix . 'kitchen';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="deleted successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}
// Kitchen end

// Bathroom start
if (isset($_POST['bathroom_submit'])) {
    $tableName = $table_prefix . 'bathroom';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="You have added successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}

if (isset($_POST['bathroom_delete_id'])) {
    $id = $_REQUEST['bathroom_delete_id'];
    $tableName = $table_prefix . 'bathroom';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="deleted successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}
// Bathroom end

// Bedroom Remodeling start
if (isset($_POST['bedroom_remodeling_submit'])) {
    $tableName = $table_prefix . 'bedroom_remodeling';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="You have added successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}

if (isset($_POST['bedroom_remodeling_delete_id'])) {
    $id = $_REQUEST['bedroom_remodeling_delete_id'];
    $tableName = $table_prefix . 'bedroom_remodeling';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="deleted successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}
// Bedroom Remodeling end

// Front Room start
if (isset($_POST['front_room_submit'])) {
    $tableName = $table_prefix . 'front_room';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="You have added successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}

if (isset($_POST['front_room_delete_id'])) {
    $id = $_REQUEST['front_room_delete_id'];
    $tableName = $table_prefix . 'front_room';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="deleted successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}
// Front Room end

// Family Room start
if (isset($_POST['family_room_submit'])) {
    $tableName = $table_prefix . 'family_room';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="You have added successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}

if (isset($_POST['family_room_delete_id'])) {
    $id = $_REQUEST['family_room_delete_id'];
    $tableName = $table_prefix . 'family_room';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="deleted successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}
// Family Room end

// Office Remodeling start
if (isset($_POST['office_remodeling_submit'])) {
    $tableName = $table_prefix . 'office_remodeling';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="You have added successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}

if (isset($_POST['office_remodeling_delete_id'])) {
    $id = $_REQUEST['office_remodeling_delete_id'];
    $tableName = $table_prefix . 'office_remodeling';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="deleted successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}
// Office Remodeling end

// Basement Remodeling start
if (isset($_POST['basement_remodeling_submit'])) {
    $tableName = $table_prefix . 'basement_remodeling';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="You have added successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}

if (isset($_POST['basement_remodeling_delete_id'])) {
    $id = $_REQUEST['basement_remodeling_delete_id'];
    $tableName = $table_prefix . 'basement_remodeling';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="deleted successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}
// Basement Remodeling end


if (isset($_REQUEST['home_remodel_update'])) {
    $tableName = $table_prefix . $_REQUEST['tableName'];
    $id = $_REQUEST['edit_id'];
    $title = $_REQUEST['edit_title'];
    $amount = $_REQUEST['edit_amount'];
    $result = $wpdb->update($tableName, array(
        "title" => $title,
        "amount" => $amount
    ), array('id' => $id));
    wp_reset_query();
    if ($result == true) {
        $icon ="success";
        $message ="You have updated successfully";
        toastAlert($icon,$message);
    } else {
        $icon ="error";
        $message ="Something went wrong!";
        toastAlert($icon,$message);
    }
}

function toastAlert($icon,$message)
{
    ?>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "bottom-end",
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
        Toast.fire({
            icon: "<?=$icon?>",
            title: "<?=$message?>"
        });
    </script>
    <?php
}


$table = $table_prefix . 'home_size';
$sql = "select * from $table";
$home_size_result = $wpdb->get_results($sql);

$table2 = $table_prefix . 'quality_level';
$sql2 = "select * from $table2";
$quality_level_result = $wpdb->get_results($sql2);

$table3 = $table_prefix . 'kitchen';
$sql3 = "select * from $table3";
$kitchen_result = $wpdb->get_results($sql3);

$table4 = $table_prefix . 'bathroom';
$sql4 = "select * from $table4";
$bathroom_result = $wpdb->get_results($sql4);

$table5 = $table_prefix . 'bedroom_remodeling';
$sql5 = "select * from $table5";
$bedroom_remodeling_result = $wpdb->get_results($sql5);

$table6 = $table_prefix . 'front_room';
$sql6 = "select * from $table6";
$front_room_result = $wpdb->get_results($sql6);

$table7 = $table_prefix . 'family_room';
$sql7 = "select * from $table7";
$family_room_result = $wpdb->get_results($sql7);

$table8 = $table_prefix . 'office_remodeling';
$sql8 = "select * from $table8";
$office_remodeling_result = $wpdb->get_results($sql8);

$table9 = $table_prefix . 'basement_remodeling';
$sql9 = "select * from $table9";
$basement_remodeling_result = $wpdb->get_results($sql9);

// print_r($result);
?>

<section class="mt-4">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <ul class="nav nav-fill nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="fill-tab-0" data-bs-toggle="tab" href="#home_size_tab" role="tab" aria-controls="home_size_tab" aria-selected="true">Home Size </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-3" data-bs-toggle="tab" href="#quality_level_tab" role="tab" aria-controls="quality_level_tab" aria-selected="false"> Remodelling Quality Level</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-1" data-bs-toggle="tab" href="#kitchen_tab" role="tab" aria-controls="kitchen_tab" aria-selected="false"> Kitchen </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-2" data-bs-toggle="tab" href="#bathroom_tab" role="tab" aria-controls="bathroom_tab" aria-selected="false"> Bathroom</a>
                    </li>

                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-4 " data-bs-toggle="tab" href="#bedroom_remodeling_tab" role="tab" aria-controls="bedroom_remodeling_tab" aria-selected="false"> Bedroom Remodeling</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-5" data-bs-toggle="tab" href="#front_room_tab" role="tab" aria-controls="front_room_tab" aria-selected="false">Front Room</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-6" data-bs-toggle="tab" href="#family_room_tab" role="tab" aria-controls="family_room_tab" aria-selected="false">Family Room</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-7" data-bs-toggle="tab" href="#office_remodeling_tab" role="tab" aria-controls="office_remodeling_tab" aria-selected="false">Office Remodeling</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-7" data-bs-toggle="tab" href="#basement_remodeling_tab" role="tab" aria-controls="basement_remodeling_tab" aria-selected="false">Basement Remodeling</a>
                    </li>
                </ul>
                <div class="tab-content pt-5" id="tab-content">
                    <div class="tab-pane active" id="home_size_tab" role="tabpanel" aria-labelledby="fill-tab-0">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Kitchen Size List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($home_size_result as $key => $list) {
                                        ?>
                                            <tr>
                                                <td><?= $key + 1 ?></td>
                                                <td><?= stripslashes($list->title) ?></td>
                                                <td>$<?= $list->amount ?></td>
                                                <td>
                                                    <div class="d-flex">
                                                        <button class="btn btn-primary btn-sm rounded-0"
                                                            data-id="<?= $list->id ?>"
                                                            data-title="<?= htmlspecialchars($list->title, ENT_QUOTES) ?>"
                                                            data-amount="<?= $list->amount ?>"
                                                            onclick="home_size_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="home_size_delete_id" value="<?= $list->id ?>">
                                                            <button class="btn btn-danger btn-sm rounded-0" onclick="if(confirm('Are you sure to delete?')){return true;}else{return false;}">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Add Home Size</h5>
                                    <form action="" method="post">
                                        <div class="my-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title" required>
                                        </div>
                                        <div class="my-2">
                                            <label class="form-label">Amount</label>
                                            <input type="number" step="any" class="form-control" name="amount" placeholder="Amount" required>
                                        </div>
                                        <div class="my-2">
                                            <button class="btn btn-success" type="submit" name="home_size_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="quality_level_tab" role="tabpanel" aria-labelledby="fill-tab-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Remodelling Quality Level</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($quality_level_result as $key => $list) {
                                        ?>
                                            <tr>
                                                <td><?= $key + 1 ?></td>
                                                <td><?= stripslashes($list->title) ?></td>
                                                <td>$<?= $list->amount ?></td>
                                                <td>
                                                    <div class="d-flex">
                                                        <button class="btn btn-primary btn-sm rounded-0"
                                                            data-id="<?= $list->id ?>"
                                                            data-title="<?= htmlspecialchars($list->title, ENT_QUOTES) ?>"
                                                            data-amount="<?= $list->amount ?>"
                                                            onclick="quality_level_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="quality_level_delete_id" value="<?= $list->id ?>">
                                                            <button class="btn btn-danger btn-sm rounded-0" onclick="if(confirm('Are you sure to delete?')){return true;}else{return false;}">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Add Remodelling Quality Level</h5>
                                    <form action="" method="post">
                                        <div class="my-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title" required>
                                        </div>
                                        <div class="my-2">
                                            <label class="form-label">Amount</label>
                                            <input type="number" step="any" class="form-control" name="amount" placeholder="Amount" required>
                                        </div>
                                        <div class="my-2">
                                            <button class="btn btn-success" type="submit" name="quality_level_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="kitchen_tab" role="tabpanel" aria-labelledby="fill-tab-1">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Kitchen List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($kitchen_result as $key => $list) {
                                        ?>
                                            <tr>
                                                <td><?= $key + 1 ?></td>
                                                <td><?= stripslashes($list->title) ?></td>
                                                <td>$<?= $list->amount ?></td>
                                                <td>
                                                    <div class="d-flex">
                                                        <button class="btn btn-primary btn-sm rounded-0"
                                                            data-id="<?= $list->id ?>"
                                                            data-title="<?= htmlspecialchars($list->title, ENT_QUOTES) ?>"
                                                            data-amount="<?= $list->amount ?>"
                                                            onclick="kitchen_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="kitchen_delete_id" value="<?= $list->id ?>">
                                                            <button class="btn btn-danger btn-sm rounded-0" onclick="if(confirm('Are you sure to delete?')){return true;}else{return false;}">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Add Kitchen</h5>
                                    <form action="" method="post">
                                        <div class="my-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title" required>
                                        </div>
                                        <div class="my-2">
                                            <label class="form-label">Amount</label>
                                            <input type="number" step="any" class="form-control" name="amount" placeholder="Amount" required>
                                        </div>
                                        <div class="my-2">
                                            <button class="btn btn-success" type="submit" name="kitchen_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="bathroom_tab" role="tabpanel" aria-labelledby="fill-tab-2">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Bathroom List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($bathroom_result as $key => $list) {
                                        ?>
                                            <tr>
                                                <td><?= $key + 1 ?></td>
                                                <td><?= stripslashes($list->title) ?></td>
                                                <td>$<?= $list->amount ?></td>
                                                <td>
                                                    <div class="d-flex">
                                                        <button class="btn btn-primary btn-sm rounded-0"
                                                            data-id="<?= $list->id ?>"
                                                            data-title="<?= htmlspecialchars($list->title, ENT_QUOTES) ?>"
                                                            data-amount="<?= $list->amount ?>"
                                                            onclick="bathroom_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="bathroom_delete_id" value="<?= $list->id ?>">
                                                            <button class="btn btn-danger btn-sm rounded-0" onclick="if(confirm('Are you sure to delete?')){return true;}else{return false;}">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Add Bathroom</h5>
                                    <form action="" method="post">
                                        <div class="my-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title" required>
                                        </div>
                                        <div class="my-2">
                                            <label class="form-label">Amount</label>
                                            <input type="number" step="any" class="form-control" name="amount" placeholder="Amount" required>
                                        </div>
                                        <div class="my-2">
                                            <button class="btn btn-success" type="submit" name="bathroom_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="bedroom_remodeling_tab" role="tabpanel" aria-labelledby="fill-tab-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Bedroom Remodeling List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($bedroom_remodeling_result as $key => $list) {
                                        ?>
                                            <tr>
                                                <td><?= $key + 1 ?></td>
                                                <td><?= stripslashes($list->title) ?></td>
                                                <td>$<?= $list->amount ?></td>
                                                <td>
                                                    <div class="d-flex">
                                                        <button class="btn btn-primary btn-sm rounded-0"
                                                            data-id="<?= $list->id ?>"
                                                            data-title="<?= htmlspecialchars($list->title, ENT_QUOTES) ?>"
                                                            data-amount="<?= $list->amount ?>"
                                                            onclick="bedroom_remodeling_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="bedroom_remodeling_delete_id" value="<?= $list->id ?>">
                                                            <button class="btn btn-danger btn-sm rounded-0" onclick="if(confirm('Are you sure to delete?')){return true;}else{return false;}">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Add Bedroom Remodeling</h5>
                                    <form action="" method="post">
                                        <div class="my-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title" required>
                                        </div>
                                        <div class="my-2">
                                            <label class="form-label">Amount</label>
                                            <input type="number" step="any" class="form-control" name="amount" placeholder="Amount" required>
                                        </div>
                                        <div class="my-2">
                                            <button class="btn btn-success" type="submit" name="bedroom_remodeling_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="front_room_tab" role="tabpanel" aria-labelledby="fill-tab-5">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Front Room List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($front_room_result as $key => $list) {
                                        ?>
                                            <tr>
                                                <td><?= $key + 1 ?></td>
                                                <td><?= stripslashes($list->title) ?></td>
                                                <td>$<?= $list->amount ?></td>
                                                <td>
                                                    <div class="d-flex">
                                                        <button class="btn btn-primary btn-sm rounded-0"
                                                            data-id="<?= $list->id ?>"
                                                            data-title="<?= htmlspecialchars($list->title, ENT_QUOTES) ?>"
                                                            data-amount="<?= $list->amount ?>"
                                                            onclick="front_room_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="front_room_delete_id" value="<?= $list->id ?>">
                                                            <button class="btn btn-danger btn-sm rounded-0" onclick="if(confirm('Are you sure to delete?')){return true;}else{return false;}">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Add Front Room</h5>
                                    <form action="" method="post">
                                        <div class="my-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title" required>
                                        </div>
                                        <div class="my-2">
                                            <label class="form-label">Amount</label>
                                            <input type="number" step="any" class="form-control" name="amount" placeholder="Amount" required>
                                        </div>
                                        <div class="my-2">
                                            <button class="btn btn-success" type="submit" name="front_room_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="family_room_tab" role="tabpanel" aria-labelledby="fill-tab-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Family Room List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($family_room_result as $key => $list) {
                                        ?>
                                            <tr>
                                                <td><?= $key + 1 ?></td>
                                                <td><?= stripslashes($list->title) ?></td>
                                                <td>$<?= $list->amount ?></td>
                                                <td>
                                                    <div class="d-flex">
                                                        <button class="btn btn-primary btn-sm rounded-0"
                                                            data-id="<?= $list->id ?>"
                                                            data-title="<?= htmlspecialchars($list->title, ENT_QUOTES) ?>"
                                                            data-amount="<?= $list->amount ?>"
                                                            onclick="family_room_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="family_room_delete_id" value="<?= $list->id ?>">
                                                            <button class="btn btn-danger btn-sm rounded-0" onclick="if(confirm('Are you sure to delete?')){return true;}else{return false;}">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Add Family Room</h5>
                                    <form action="" method="post">
                                        <div class="my-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title" required>
                                        </div>
                                        <div class="my-2">
                                            <label class="form-label">Amount</label>
                                            <input type="number" step="any" class="form-control" name="amount" placeholder="Amount" required>
                                        </div>
                                        <div class="my-2">
                                            <button class="btn btn-success" type="submit" name="family_room_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="office_remodeling_tab" role="tabpanel" aria-labelledby="fill-tab-7">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Office Remodeling List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($office_remodeling_result as $key => $list) {
                                        ?>
                                            <tr>
                                                <td><?= $key + 1 ?></td>
                                                <td><?= stripslashes($list->title) ?></td>
                                                <td>$<?= $list->amount ?></td>
                                                <td>
                                                    <div class="d-flex">
                                                        <button class="btn btn-primary btn-sm rounded-0"
                                                            data-id="<?= $list->id ?>"
                                                            data-title="<?= htmlspecialchars($list->title, ENT_QUOTES) ?>"
                                                            data-amount="<?= $list->amount ?>"
                                                            onclick="office_remodeling_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="office_remodeling_delete_id" value="<?= $list->id ?>">
                                                            <button class="btn btn-danger btn-sm rounded-0" onclick="if(confirm('Are you sure to delete?')){return true;}else{return false;}">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Add Office Remodeling</h5>
                                    <form action="" method="post">
                                        <div class="my-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title" required>
                                        </div>
                                        <div class="my-2">
                                            <label class="form-label">Amount</label>
                                            <input type="number" step="any" class="form-control" name="amount" placeholder="Amount" required>
                                        </div>
                                        <div class="my-2">
                                            <button class="btn btn-success" type="submit" name="office_remodeling_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="basement_remodeling_tab" role="tabpanel" aria-labelledby="fill-tab-7">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Basement Remodeling List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($basement_remodeling_result as $key => $list) {
                                        ?>
                                            <tr>
                                                <td><?= $key + 1 ?></td>
                                                <td><?= stripslashes($list->title) ?></td>
                                                <td>$<?= $list->amount ?></td>
                                                <td>
                                                    <div class="d-flex">
                                                        <button class="btn btn-primary btn-sm rounded-0"
                                                            data-id="<?= $list->id ?>"
                                                            data-title="<?= htmlspecialchars($list->title, ENT_QUOTES) ?>"
                                                            data-amount="<?= $list->amount ?>"
                                                            onclick="basement_remodeling_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="basement_remodeling_delete_id" value="<?= $list->id ?>">
                                                            <button class="btn btn-danger btn-sm rounded-0" onclick="if(confirm('Are you sure to delete?')){return true;}else{return false;}">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Add Basement Remodeling</h5>
                                    <form action="" method="post">
                                        <div class="my-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Title" required>
                                        </div>
                                        <div class="my-2">
                                            <label class="form-label">Amount</label>
                                            <input type="number" step="any" class="form-control" name="amount" placeholder="Amount" required>
                                        </div>
                                        <div class="my-2">
                                            <button class="btn btn-success" type="submit" name="basement_remodeling_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


        </div>
    </div>
</section>


<section>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="custom-modal modal fade show" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="modal-header">
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="edit_modal_close_btn()"></button>
                                    </div>
                                    <div class="custom-modal-body p-4">
                                        <h4 class="text-center" id="heading"></h4>
                                        <form action="" method="post">
                                            <div class="row">
                                                <div class="col-md-12 d-flex">
                                                    <input type="hidden" id="edit_id" name="edit_id">
                                                    <input type="hidden" id="tableName" name="tableName">
                                                    <form action="" method="post">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="my-2">
                                                                    <label class="form-label">Title</label>
                                                                    <input type="text" class="form-control" name="edit_title" id="edit_title" placeholder="Title" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="my-2">
                                                                    <label class="form-label">Amount</label>
                                                                    <input type="number" step="any" class="form-control" name="edit_amount" id="edit_amount" placeholder="Amount" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="my-2">
                                                                    <button class="btn btn-success" type="submit" name="home_remodel_update">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<script src="<?php echo esc_url(plugins_url('../assets/js/bootstrap.bundle.min.js', __FILE__)); ?>"></script>
<script src="<?php echo esc_url(plugins_url('../assets/js/custom.js', __FILE__)); ?>"></script>