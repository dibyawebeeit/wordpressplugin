<?php
global $wpdb;
global $table_prefix;

// Home Size 
$table = $table_prefix . 'home_size';
$sql = "select * from $table";
$home_size_result = $wpdb->get_results($sql);
wp_reset_query();

// Quality Level
$table2 = $table_prefix . 'quality_level';
$sql2 = "select * from $table2";
$quality_level_result = $wpdb->get_results($sql2);
wp_reset_query();

// Kitchen
$table3 = $table_prefix . 'kitchen';
$sql3 = "select * from $table3";
$kitchen_result = $wpdb->get_results($sql3);
wp_reset_query();

// Bathroom
$table4 = $table_prefix . 'bathroom';
$sql4 = "select * from $table4";
$bathroom_result = $wpdb->get_results($sql4);
wp_reset_query();

// Bedroom Remodeling
$table5 = $table_prefix . 'bedroom_remodeling';
$sql5 = "select * from $table5";
$bedroom_remodeling_result = $wpdb->get_results($sql5);
wp_reset_query();

// Front Room
$table6 = $table_prefix . 'front_room';
$sql6 = "select * from $table6";
$front_room_result = $wpdb->get_results($sql6);
wp_reset_query();

// Family Room
$table7 = $table_prefix . 'family_room';
$sql7 = "select * from $table7";
$family_room_result = $wpdb->get_results($sql7);
wp_reset_query();

// Office Remodeling
$table8 = $table_prefix . 'office_remodeling';
$sql8 = "select * from $table8";
$office_remodeling_result = $wpdb->get_results($sql8);
wp_reset_query();

// Basement Remodeling
$table9 = $table_prefix . 'basement_remodeling';
$sql9 = "select * from $table9";
$basement_remodeling_result = $wpdb->get_results($sql9);
wp_reset_query();

// print_r($result);

$home_size_amount = $home_size_result[0]->amount;
$quality_level_amount = $quality_level_result[0]->amount;
$kitchen_amount = $kitchen_result[0]->amount;
$bathroom_amount = $bathroom_result[0]->amount;
$bedroom_remodeling_amount = $bedroom_remodeling_result[0]->amount;
$front_room_amount = $front_room_result[0]->amount;
$family_room_amount = $family_room_result[0]->amount;
$office_remodeling_amount = $office_remodeling_result[0]->amount;
$basement_remodeling_amount = $basement_remodeling_result[0]->amount;

$totalAmount = round($home_size_amount + $quality_level_amount + $kitchen_amount + $bathroom_amount + $bedroom_remodeling_amount + $front_room_amount + $family_room_amount + $office_remodeling_amount + $basement_remodeling_amount);
$percentage = 15;
$percentageAmount = round((($totalAmount * $percentage) / 100));
$lowerAmount = number_format(round($totalAmount - $percentageAmount));
$upperAmount = number_format(round($totalAmount + $percentageAmount));


?>

<link rel="stylesheet" href="<?php echo esc_url(plugins_url('../assets/css/style.css', __FILE__)); ?>">
<script src="<?php echo esc_url(plugins_url('../assets/js/sweetalert2.js', __FILE__)); ?>"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />
<?php
if (isset($_POST['submit_home_calculator_email'])) {
    $home_size_text = $_REQUEST['home_size_text'];
    $quality_level_text = $_REQUEST['quality_level_text'];
    $kitchen_text = $_REQUEST['kitchen_text'];
    $bathroom_text = $_REQUEST['bathroom_text'];
    $bedroom_remodeling_text = $_REQUEST['bedroom_remodeling_text'];
    $front_room_text = $_REQUEST['front_room_text'];
    $family_room_text = $_REQUEST['family_room_text'];
    $office_remodeling_text = $_REQUEST['office_remodeling_text'];
    $basement_remodeling_text = $_REQUEST['basement_remodeling_text'];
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
    $msg .= "<h3>Whole Home Restoration Estimation : </h3>";
    $msg .= "<p><b>Home Size : </b>" . $home_size_text . "</p>";
    $msg .= "<p><b>Remodeling Quality Level : </b>" . $quality_level_text . "</p>";
    $msg .= "<p><b>Kitchen : </b>" . $kitchen_text . "</p>";
    $msg .= "<p><b>Bathrooms : </b>" . $bathroom_text . "</p>";
    $msg .= "<p><b>Bathrooms Remodeling : </b>" . $bedroom_remodeling_text . "</p>";
    $msg .= "<p><b>Front Room : </b>" . $front_room_text . "</p>";
    $msg .= "<p><b>Family Room : </b>" . $family_room_text . "</p>";
    $msg .= "<p><b>Office Remodeling : </b>" . $office_remodeling_text . "</p>";
    $msg .= "<p><b>Basement Remodeling : </b>" . $basement_remodeling_text . "</p>";
    $msg .= "<p><b>Price : </b> $" . $loweramount_text . " - $" . $upperamount_text . "</p>";


    $to = array($email, 'tyrone@woodlandcg.com');
    // $to = $email;
    $subject = 'Whole Home Restoration Estimation- Cost To Build Home';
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
                    <h3 style="display:none;" class="text-center">Whole Home Restoration Calculator</h3>
                    <div class="row px-4">
                        <div class="col-md-5">
                            <div class="calculator-form">
                                <div class="">
                                    <label class="form-label">Home Size</label>
                                    <div class="select-main-c"><select class="form-control"  id="home_size">
                                        <?php
                                        foreach ($home_size_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>
                                <div class="">
                                    <label class="form-label"> Remodelling Quallity Level</label>
                                    <div class="select-main-c"><select class="form-control" id="quality_level">
                                        <?php
                                        foreach ($quality_level_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select></div>
                                </div>
                                <div class="">
                                    <label class="form-label">Kitchen</label>
                                    <div class="select-main-c"><select class="form-control" id="kitchen">
                                        <?php
                                        foreach ($kitchen_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select></div>
                                </div>
                                <div class="">
                                    <label class="form-label">Bathrooms</label>
                                   <div class="select-main-c"> <select class="form-control" id="bathroom">
                                        <?php
                                        foreach ($bathroom_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>

                                <div class="">
                                    <label class="form-label">Bedroom Remodeling</label>
                                    <div class="select-main-c"><select class="form-control" id="bedroom_remodeling">
                                        <?php
                                        foreach ($bedroom_remodeling_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>
                                <div class="">
                                    <label class="form-label">Front Room</label>
                                    <div class="select-main-c"><select class="form-control" id="front_room">
                                        <?php
                                        foreach ($front_room_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>

                                <div class="">
                                    <label class="form-label">Family Room</label>
                                    <div class="select-main-c"><select class="form-control" id="family_room">
                                        <?php
                                        foreach ($family_room_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>
                                <div class="">
                                    <label class="form-label">Office Remodeling</label>
                                   <div class="select-main-c"> <select class="form-control" id="office_remodeling">
                                        <?php
                                        foreach ($office_remodeling_result as $key => $value) {
                                        ?>
                                            <option value="<?= $value->amount ?>"><?= $value->title ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    </div>
                                </div>
                                <div class="">
                                    <label class="form-label">Basement Remodeling</label>
                                   <div class="select-main-c"> <select class="form-control" id="basement_remodeling">
                                        <?php
                                        foreach ($basement_remodeling_result as $key => $value) {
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
                                <div class="button1 mb-2" id="email_to_me" data-fancybox="home_remodeling_teampopup" data-src="#home_remodeling_teampopup">EMAIL TO ME</div>

                                <a href="#gform_wrapper_1">
                                    <div class="button2 mb-2">PROJECT FORM</div>
                                </a>
                                <p>Get a estimate from home restoration</p>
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

        <div class="team-popup calculate-modal" id="home_remodeling_teampopup">
            <div class="popup-wrapper">
                <div class="content">
                    <h3>Enter your email to get your estimated project cost</h3>
                    <form action="<?php echo get_permalink() ?>" method="post">
                        <div class="email-form">
                            <input type="hidden" id="home_size_text" name="home_size_text">
                            <input type="hidden" id="quality_level_text" name="quality_level_text">
                            <input type="hidden" id="kitchen_text" name="kitchen_text">
                            <input type="hidden" id="bathroom_text" name="bathroom_text">
                            <input type="hidden" id="bedroom_remodeling_text" name="bedroom_remodeling_text">
                            <input type="hidden" id="front_room_text" name="front_room_text">
                            <input type="hidden" id="family_room_text" name="family_room_text">
                            <input type="hidden" id="office_remodeling_text" name="office_remodeling_text">
                            <input type="hidden" id="basement_remodeling_text" name="basement_remodeling_text">
                            <input type="hidden" id="loweramount_text" name="loweramount_text">
                            <input type="hidden" id="upperamount_text" name="upperamount_text">
                            <input class="calculate-email" placeholder="First Name" type="text" name="first_name" required>
                            <input class="calculate-email" placeholder="Last Name" type="text" name="last_name" required>
                            <input class="calculate-email" placeholder="Phone Number" type="tel" name="phone" id="gc_phone" required>
                            <input class="calculate-email" placeholder="Email" type="email" name="email" required>
                            <input class="email-submit-button" type="submit" name="submit_home_calculator_email">
                        </div>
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