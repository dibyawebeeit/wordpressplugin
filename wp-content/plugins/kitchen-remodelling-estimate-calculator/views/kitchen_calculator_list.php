<?php
global $wpdb;
global $table_prefix;
?>

<link rel="stylesheet" href="<?php echo esc_url(plugins_url('../assets/css/bootstrap.min.css', __FILE__)); ?>">
<script src="<?php echo esc_url(plugins_url('../assets/js/sweetalert2.js', __FILE__)); ?>"></script>

<?php

// Kitchen size start
if (isset($_POST['kitchen_size_submit'])) {
    $tableName = $table_prefix . 'kitchen_size';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "You have added successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

if (isset($_POST['kitchen_size_delete_id'])) {
    $id = $_REQUEST['kitchen_size_delete_id'];
    $tableName = $table_prefix . 'kitchen_size';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "Deleted successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

// kitchen size end

// kitchen remodelling start 

if (isset($_POST['kitchen_remodelling_submit'])) {
    $tableName = $table_prefix . 'kitchen_remodelling';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "You have added successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

if (isset($_POST['kitchen_remodelling_delete_id'])) {
    $id = $_REQUEST['kitchen_remodelling_delete_id'];
    $tableName = $table_prefix . 'kitchen_remodelling';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "Deleted successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

// kitchen remodelling end 



//kitchen cabinet start

if (isset($_POST['kitchen_cabinet_submit'])) {
    $tableName = $table_prefix . 'kitchen_cabinet';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "You have added successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

if (isset($_POST['kitchen_cabinet_delete_id'])) {
    $id = $_REQUEST['kitchen_cabinet_delete_id'];
    $tableName = $table_prefix . 'kitchen_cabinet';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "Deleted successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}
//kitchen cabinet end



// kitchen appliance start 
if (isset($_POST['kitchen_appliance_submit'])) {
    $tableName = $table_prefix . 'kitchen_appliance';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "You have added successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

if (isset($_POST['kitchen_appliance_delete_id'])) {
    $id = $_REQUEST['kitchen_appliance_delete_id'];
    $tableName = $table_prefix . 'kitchen_appliance';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "Deleted successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

// kitchen appliance end



// kitchen countertop start 

if (isset($_POST['kitchen_countertop_submit'])) {
    $tableName = $table_prefix . 'kitchen_countertop';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "You have added successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

if (isset($_POST['kitchen_countertop_delete_id'])) {
    $id = $_REQUEST['kitchen_countertop_delete_id'];
    $tableName = $table_prefix . 'kitchen_countertop';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "Deleted successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}
// kitchen countertop end


// kitchen backsplash material start
if (isset($_POST['kitchen_backsplash_material_submit'])) {
    $tableName = $table_prefix . 'kitchen_backsplash_material';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "You have added successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

if (isset($_POST['kitchen_backsplash_material_delete_id'])) {
    $id = $_REQUEST['kitchen_backsplash_material_delete_id'];
    $tableName = $table_prefix . 'kitchen_backsplash_material';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "Deleted successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}
// kitchen backsplash material end


// kitchen plumbing start
if (isset($_POST['kitchen_plumbing_submit'])) {
    $tableName = $table_prefix . 'kitchen_plumbing';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "You have added successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

if (isset($_POST['kitchen_plumbing_delete_id'])) {
    $id = $_REQUEST['kitchen_plumbing_delete_id'];
    $tableName = $table_prefix . 'kitchen_plumbing';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "Deleted successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}
// kitchen plumbing end


// kitchen electrical start
if (isset($_POST['kitchen_electrical_submit'])) {
    $tableName = $table_prefix . 'kitchen_electrical';
    $title = $_REQUEST['title'];
    $amount = $_REQUEST['amount'];
    $result = $wpdb->insert($tableName, array(
        "title" => $title,
        "amount" => $amount
    ));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "You have added successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}

if (isset($_POST['kitchen_electrical_delete_id'])) {
    $id = $_REQUEST['kitchen_electrical_delete_id'];
    $tableName = $table_prefix . 'kitchen_electrical';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    if ($result == true) {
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
                icon: "success",
                title: "Deleted successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
    <?php
    }
}
// kitchen electrical end


if (isset($_REQUEST['kitchen_update'])) {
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
                icon: "success",
                title: "You have updated successfully"
            });
        </script>
    <?php
    } else {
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
                icon: "error",
                title: "Something went wrong!"
            });
        </script>
<?php
    }
}


$table = $table_prefix . 'kitchen_size';
$sql = "select * from $table";
$kitchen_size_result = $wpdb->get_results($sql);

$table2 = $table_prefix . 'kitchen_remodelling';
$sql2 = "select * from $table2";
$kitchen_remodelling_result = $wpdb->get_results($sql2);

$table3 = $table_prefix . 'kitchen_cabinet';
$sql3 = "select * from $table3";
$kitchen_cabinet_result = $wpdb->get_results($sql3);

$table4 = $table_prefix . 'kitchen_appliance';
$sql4 = "select * from $table4";
$kitchen_appliance_result = $wpdb->get_results($sql4);

$table5 = $table_prefix . 'kitchen_countertop';
$sql5 = "select * from $table5";
$kitchen_countertop_result = $wpdb->get_results($sql5);

$table6 = $table_prefix . 'kitchen_backsplash_material';
$sql6 = "select * from $table6";
$kitchen_backsplash_material_result = $wpdb->get_results($sql6);

$table7 = $table_prefix . 'kitchen_plumbing';
$sql7 = "select * from $table7";
$kitchen_plumbing_result = $wpdb->get_results($sql7);

$table8 = $table_prefix . 'kitchen_electrical';
$sql8 = "select * from $table8";
$kitchen_electrical_result = $wpdb->get_results($sql8);

// print_r($result);
?>

<section class="mt-4">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <ul class="nav nav-fill nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="fill-tab-0" data-bs-toggle="tab" href="#kitchen-size-tab" role="tab" aria-controls="kitchen-size-tab" aria-selected="true"> Size </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-3" data-bs-toggle="tab" href="#kitchen-remodelling-tab" role="tab" aria-controls="kitchen-remodelling-tab" aria-selected="false"> Remodelling</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-1" data-bs-toggle="tab" href="#kitchen-cabinet-tab" role="tab" aria-controls="kitchen-cabinet-tab" aria-selected="false"> Cabinet </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-2" data-bs-toggle="tab" href="#kitchen-appliance-tab" role="tab" aria-controls="kitchen-appliance-tab" aria-selected="false"> Appliance</a>
                    </li>

                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-4 " data-bs-toggle="tab" href="#kitchen-countertop-tab" role="tab" aria-controls="kitchen-countertop-tab" aria-selected="false"> Countertop</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-5" data-bs-toggle="tab" href="#kitchen-backsplash-material-tab" role="tab" aria-controls="kitchen-backsplash-material-tab" aria-selected="false">Backsplash Material</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-6" data-bs-toggle="tab" href="#kitchen-plumbing-tab" role="tab" aria-controls="kitchen-plumbing-tab" aria-selected="false">Plumbing</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="fill-tab-7" data-bs-toggle="tab" href="#kitchen-electrical-tab" role="tab" aria-controls="kitchen-electrical-tab" aria-selected="false">Electrical</a>
                    </li>
                </ul>
                <div class="tab-content pt-5" id="tab-content">
                    <div class="tab-pane active" id="kitchen-size-tab" role="tabpanel" aria-labelledby="fill-tab-0">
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
                                        foreach ($kitchen_size_result as $key => $list) {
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
                                                            onclick="kitchen_size_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="kitchen_size_delete_id" value="<?= $list->id ?>">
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
                                    <h5>Add Kitchen Size</h5>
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
                                            <button class="btn btn-success" type="submit" name="kitchen_size_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="kitchen-remodelling-tab" role="tabpanel" aria-labelledby="fill-tab-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Remodelling List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($kitchen_remodelling_result as $key => $list) {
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
                                                            onclick="kitchen_remodelling_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="kitchen_remodelling_delete_id" value="<?= $list->id ?>">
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
                                    <h5>Add Kitchen Remodelling</h5>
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
                                            <button class="btn btn-success" type="submit" name="kitchen_remodelling_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="kitchen-cabinet-tab" role="tabpanel" aria-labelledby="fill-tab-1">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Cabinet List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($kitchen_cabinet_result as $key => $list) {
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
                                                            onclick="kitchen_cabinet_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="kitchen_cabinet_delete_id" value="<?= $list->id ?>">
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
                                    <h5>Add Cabinet</h5>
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
                                            <button class="btn btn-success" type="submit" name="kitchen_cabinet_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="kitchen-appliance-tab" role="tabpanel" aria-labelledby="fill-tab-2">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Appliance List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($kitchen_appliance_result as $key => $list) {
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
                                                            onclick="kitchen_appliance_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="kitchen_appliance_delete_id" value="<?= $list->id ?>">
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
                                    <h5>Add Kitchen Appliance</h5>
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
                                            <button class="btn btn-success" type="submit" name="kitchen_appliance_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="kitchen-countertop-tab" role="tabpanel" aria-labelledby="fill-tab-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Kitchen Countertop List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($kitchen_countertop_result as $key => $list) {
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
                                                            onclick="kitchen_countertop_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="kitchen_countertop_delete_id" value="<?= $list->id ?>">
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
                                    <h5>Add Countertop</h5>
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
                                            <button class="btn btn-success" type="submit" name="kitchen_countertop_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="kitchen-backsplash-material-tab" role="tabpanel" aria-labelledby="fill-tab-5">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Backsplash Material List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($kitchen_backsplash_material_result as $key => $list) {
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
                                                            onclick="kitchen_backsplash_material_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="kitchen_backsplash_material_delete_id" value="<?= $list->id ?>">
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
                                    <h5>Add Backsplash Material</h5>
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
                                            <button class="btn btn-success" type="submit" name="kitchen_backsplash_material_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="kitchen-plumbing-tab" role="tabpanel" aria-labelledby="fill-tab-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Plumbing List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($kitchen_plumbing_result as $key => $list) {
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
                                                            onclick="kitchen_plumbing_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="kitchen_plumbing_delete_id" value="<?= $list->id ?>">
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
                                    <h5>Add Plumbing</h5>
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
                                            <button class="btn btn-success" type="submit" name="kitchen_plumbing_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="kitchen-electrical-tab" role="tabpanel" aria-labelledby="fill-tab-7">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <h5>Electrical List</h5>
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Sl</th>
                                            <th>Title</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>

                                        <?php
                                        foreach ($kitchen_electrical_result as $key => $list) {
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
                                                            onclick="kitchen_electrical_edit_btn(this)">Edit</button>
                                                        <form action="" method="post">
                                                            <input type="hidden" name="kitchen_electrical_delete_id" value="<?= $list->id ?>">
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
                                    <h5>Add Electrical</h5>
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
                                            <button class="btn btn-success" type="submit" name="kitchen_electrical_submit">Submit</button>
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
                                                                    <button class="btn btn-success" type="submit" name="kitchen_update">Submit</button>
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