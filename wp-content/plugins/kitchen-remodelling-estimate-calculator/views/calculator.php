<?php
global $wpdb;
global $table_prefix;

// Kitchen Size 
$table = $table_prefix . 'kitchen_size';
$sql = "select * from $table";
$kitchen_size_result = $wpdb->get_results($sql);
wp_reset_query();

// Kitchen Remodelling
$table2 = $table_prefix . 'kitchen_remodelling';
$sql2 = "select * from $table2";
$kitchen_remodelling_result = $wpdb->get_results($sql2);
wp_reset_query();

// Kitchen Cabinet
$table3 = $table_prefix . 'kitchen_cabinet';
$sql3 = "select * from $table3";
$kitchen_cabinet_result = $wpdb->get_results($sql3);
wp_reset_query();

// Kitchen Appliance
$table4 = $table_prefix . 'kitchen_appliance';
$sql4 = "select * from $table4";
$kitchen_appliance_result = $wpdb->get_results($sql4);
wp_reset_query();

// Kitchen Countertop
$table5 = $table_prefix . 'kitchen_countertop';
$sql5 = "select * from $table5";
$kitchen_countertop_result = $wpdb->get_results($sql5);
wp_reset_query();

// Kitchen Backsplash Material
$table6 = $table_prefix . 'kitchen_backsplash_material';
$sql6 = "select * from $table6";
$kitchen_backsplash_material_result = $wpdb->get_results($sql6);
wp_reset_query();

// Kitchen Plumbing
$table6 = $table_prefix . 'kitchen_plumbing';
$sql6 = "select * from $table6";
$kitchen_plumbing_result = $wpdb->get_results($sql6);
wp_reset_query();

// Kitchen Electrical
$table6 = $table_prefix . 'kitchen_electrical';
$sql6 = "select * from $table6";
$kitchen_electrical_result = $wpdb->get_results($sql6);
wp_reset_query();

// print_r($result);

$kitchen_size_amount = $kitchen_size_result[0]->amount;
$kitchen_remodelling_amount = $kitchen_remodelling_result[0]->amount;
$kitchen_cabinet_amount = $kitchen_cabinet_result[0]->amount;
$kitchen_appliance_amount = $kitchen_appliance_result[0]->amount;
$kitchen_countertop_amount = $kitchen_countertop_result[0]->amount;
$kitchen_backsplash_material_amount = $kitchen_backsplash_material_result[0]->amount;
$kitchen_plumbing_amount = $kitchen_plumbing_result[0]->amount;
$kitchen_electrical_amount = $kitchen_electrical_result[0]->amount;

$totalAmount = round($kitchen_size_amount + $kitchen_remodelling_amount + $kitchen_cabinet_amount + $kitchen_appliance_amount + $kitchen_countertop_amount + $kitchen_backsplash_material_amount + $kitchen_plumbing_amount + $kitchen_electrical_amount);
$percentage = 15;
$percentageAmount = round((($totalAmount * $percentage) / 100));
$lowerAmount = number_format(round($totalAmount - $percentageAmount));
$upperAmount = number_format(round($totalAmount + $percentageAmount));


?>

<link rel="stylesheet" href="<?php echo esc_url(plugins_url('../assets/css/style.css', __FILE__)); ?>">
<script src="<?php echo esc_url(plugins_url('../assets/js/sweetalert2.js', __FILE__)); ?>"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />
<?php
if (isset($_POST['submit_calculator_email'])) {
    $kitchen_size_text = $_REQUEST['kitchen_size_text'];
    $kitchen_remodelling_text = $_REQUEST['kitchen_remodelling_text'];
    $kitchen_cabinet_text = $_REQUEST['kitchen_cabinet_text'];
    $kitchen_appliance_text = $_REQUEST['kitchen_appliance_text'];
    $kitchen_countertop_text = $_REQUEST['kitchen_countertop_text'];
    $kitchen_backsplash_material_text = $_REQUEST['kitchen_backsplash_material_text'];
    $kitchen_plumbing_text = $_REQUEST['kitchen_plumbing_text'];
    $kitchen_electrical_text = $_REQUEST['kitchen_electrical_text'];
    $loweramount_text = $_REQUEST['loweramount_text'];
    $upperamount_text = $_REQUEST['upperamount_text'];

    $first_name = $_REQUEST['first_name'];
    $last_name = $_REQUEST['last_name'];
    $phone = $_REQUEST['phone'];
    $email = $_REQUEST['email'];

    $name = $first_name . " " . $last_name;

    $msg = "<h3>User Details : </h3>";
    $msg .= "<p><b>Name : </b>" . $name . "</p>";
    $msg .= "<p><b>Phone No : </b>" . $phone . "</p>";
    $msg .= "<p><b>Email ID : </b>" . $email . "</p>";
    $msg .= "<h3>Kitchen Remodelling Estimation : </h3>";
    $msg .= "<p><b>Kitchen Size : </b>" . $kitchen_size_text . "</p>";
    $msg .= "<p><b>Kitchen Remodelling : </b>" . $kitchen_remodelling_text . "</p>";
    $msg .= "<p><b>Kitchen Cabinet : </b>" . $kitchen_cabinet_text . "</p>";
    $msg .= "<p><b>Kitchen Appliance : </b>" . $kitchen_appliance_text . "</p>";
    $msg .= "<p><b>Kitchen Countertop : </b>" . $kitchen_countertop_text . "</p>";
    $msg .= "<p><b>Kitchen Backsplash Material : </b>" . $kitchen_backsplash_material_text . "</p>";
    $msg .= "<p><b>Kitchen Plumbing : </b>" . $kitchen_plumbing_text . "</p>";
    $msg .= "<p><b>Kitchen Electrical : </b>" . $kitchen_electrical_text . "</p>";
    $msg .= "<p><b>Price : </b> $" . $loweramount_text . " - $" . $upperamount_text . "</p>";


    $to = array($email, 'tyrone@woodlandcg.com');
    // $to = $email;
    $subject = 'Kitchen Remodelling Estimation- Cost To Build Kitchen';
    $body = $msg;
    $headers = array('Content-Type: text/html; charset=UTF-8');
    // $headers[] = 'Cc: cc-recipient@example.com';  // Add CC header

    if (wp_mail($to, $subject, $body, $headers)) {
?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('popup-trigger').click();
            });
        </script>
    <?php
    } else {
    ?>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "error",
                title: "Failed to send email."
            });
        </script>
<?php
    }
}
?>

<section class="calculator-section">
    <div class="containe">
        <div class="row">
            <div class="col-md-12">
                <div class="card calculator-card p-4">
                    <h3 style="display:none;" class="text-center">Kitchen Remodelling Estimate Calculator</h3>
                    <div class="row px-4">
                        <div class="col-md-5">
                            <div class="calculator-form">
                                <div class="">
                                    <label class="form-label">Kitchen Size</label>
                                    <div class="select-main-c"><select class="form-control"  id="kitchen_size">
                                        <!-- <option value="0">Select Kitchen Size</option> -->
                                        <?php
                                        foreach ($kitchen_size_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>
                                <div class="">
                                    <label class="form-label">Kitchen Remodelling</label>
                                    <div class="select-main-c"><select class="form-control" id="kitchen_remodelling">
                                        <!-- <option value="0">Garage Doors Type</option> -->
                                        <?php
                                        foreach ($kitchen_remodelling_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select></div>
                                </div>
                                <div class="">
                                    <label class="form-label">Cabinet</label>
                                    <div class="select-main-c"><select class="form-control" id="kitchen_cabinet">
                                        <!-- <option value="0">Select Roofing Materials</option> -->
                                        <?php
                                        foreach ($kitchen_cabinet_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select></div>
                                </div>
                                <div class="">
                                    <label class="form-label">Appliance</label>
                                   <div class="select-main-c"> <select class="form-control" id="kitchen_appliance">
                                        <!-- <option value="0">Select Garage Structures Type</option> -->
                                        <?php
                                        foreach ($kitchen_appliance_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>

                                <div class="">
                                    <label class="form-label">Countertop</label>
                                    <div class="select-main-c"><select class="form-control" id="kitchen_countertop">
                                        <!-- <option value="0">Garage Plumbing</option> -->
                                        <?php
                                        foreach ($kitchen_countertop_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>
                                <div class="">
                                    <label class="form-label">Backsplash Material</label>
                                    <div class="select-main-c"><select class="form-control" id="kitchen_backsplash_material">
                                        <!-- <option value="0">Garage Electrical</option> -->
                                        <?php
                                        foreach ($kitchen_backsplash_material_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>

                                <div class="">
                                    <label class="form-label">Plumbing</label>
                                    <div class="select-main-c"><select class="form-control" id="kitchen_plumbing">
                                        <!-- <option value="0">Garage Electrical</option> -->
                                        <?php
                                        foreach ($kitchen_plumbing_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>
                                <div class="">
                                    <label class="form-label">Electrical</label>
                                   <div class="select-main-c"> <select class="form-control" id="kitchen_electrical">
                                        <!-- <option value="0">Garage Electrical</option> -->
                                        <?php
                                        foreach ($kitchen_electrical_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="calculator-estimate p-4">
                                <p>Estimated Cost</p>
                                <h4>$<span id="lowerPrice"><?= $lowerAmount ?></span> - $<span id="upperPrice"><?= $upperAmount ?></span></h4>
                                <div class="button1 mb-2" id="email_to_me" data-fancybox="kitchen_teampopup" data-src="#kitchen_teampopup">EMAIL TO ME</div>

                                <a href="#gform_wrapper_1">
                                    <div class="button2 mb-2">PROJECT FORM</div>
                                </a>
                                <p>Get a estimate from kitchen remodelling</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <a data-fancybox="thankyou-popup" data-src="#thank-you-pop" href="javascript:;" id="popup-trigger"></a>

        <div class="thankyou-popup calculate-modal" id="thank-you-pop">
            <div class="popup-wrapper">
                <div class="content">
                    <img width="300" height="99" src="https://www.woodlandconstructiongroup.com/wp-content/themes/woodland/assets/images/WCG_Web_LogoFull_512x1548-300x99.png" class="image_logo" alt="">
                    <h3 style="clear:both;">Thank You</h3>
                    <p>for contacting woodland construction group we are reviewing your info and will contact you shortly</p>
                </div>
            </div>
        </div>

        <!-- Modal -->

        <div class="team-popup calculate-modal" id="kitchen_teampopup">
            <div class="popup-wrapper">
                <div class="content">
                    <h3>Enter your email to get your estimated project cost</h3>
                    <form action="<?php echo get_permalink() ?>" method="post">
                        <div class="email-form">
                            <input type="hidden" id="kitchen_size_text" name="kitchen_size_text">
                            <input type="hidden" id="kitchen_remodelling_text" name="kitchen_remodelling_text">
                            <input type="hidden" id="kitchen_cabinet_text" name="kitchen_cabinet_text">
                            <input type="hidden" id="kitchen_appliance_text" name="kitchen_appliance_text">
                            <input type="hidden" id="kitchen_countertop_text" name="kitchen_countertop_text">
                            <input type="hidden" id="kitchen_backsplash_material_text" name="kitchen_backsplash_material_text">
                            <input type="hidden" id="kitchen_plumbing_text" name="kitchen_plumbing_text">
                            <input type="hidden" id="kitchen_electrical_text" name="kitchen_electrical_text">
                            <input type="hidden" id="loweramount_text" name="loweramount_text">
                            <input type="hidden" id="upperamount_text" name="upperamount_text">
                            <input class="calculate-email" placeholder="First Name" type="text" name="first_name" required>
                            <input class="calculate-email" placeholder="Last Name" type="text" name="last_name" required>
                            <input class="calculate-email" placeholder="Phone Number" type="tel" name="phone" id="gc_phone" required>
                            <input class="calculate-email" placeholder="Email" type="email" name="email" required>
                            <input class="email-submit-button" type="submit" name="submit_calculator_email">
                        </div>
                        <p style="clear:both; display:none;">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                            has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type
                            and scrambled it </p>
                </div>
                </form>
            </div>
        </div>








    </div>
</section>


<script src="<?php echo esc_url(plugins_url('../assets/js/bootstrap.bundle.min.js', __FILE__)); ?>"></script>
<script src="<?php echo esc_url(plugins_url('../assets/js/custom.js', __FILE__)); ?>"></script>


<script>
    document.getElementById('gc_phone').addEventListener('input', function(e) {
        var input = e.target.value.replace(/\D/g, ''); // Remove all non-digit characters
        var formattedInput = '';

        if (input.length > 0) {
            formattedInput = '(' + input.substring(0, 3);
        }
        if (input.length >= 4) {
            formattedInput += ') ' + input.substring(3, 6);
        }
        if (input.length >= 7) {
            formattedInput += '-' + input.substring(6, 10);
        }

        e.target.value = formattedInput;
    });
</script>