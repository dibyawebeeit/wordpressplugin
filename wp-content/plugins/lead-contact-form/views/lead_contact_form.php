<?php
global $wpdb;
global $table_prefix;
?>
<link rel="stylesheet" href="<?php echo esc_url(plugins_url('../assets/css/bootstrap.min.css', __FILE__)); ?>">
<script src="<?php echo esc_url(plugins_url('../assets/js/sweetalert2.js', __FILE__)); ?>"></script>

<?php
$table = $table_prefix . 'lead_contacts';
$sql = "select * from $table";
$lead_contacts_result = $wpdb->get_results($sql);
wp_reset_query();

$errors = [];
$values = $_POST;

// Define required fields
$required_fields = [
    'salutation', 'first_name', 'last_name',
    'email', 'phone', 'mobile', 'department', 'title',
    'contact_owner', 'contact_name',
    'mailing_street', 'mailing_city', 'mailing_state', 'mailing_zip', 'mailing_country',
    'shipping_address', 'shipping_city', 'shipping_state', 'shipping_zip', 'shipping_country',
    'created_by', 'modified_by'
];

// When form is submitted
if (isset($_POST['submit_lead_contact'])) {
    // Collect all values
    foreach ($_POST as $key => $val) {
        $values[$key] = trim($val);
    }

    // Remove submit button field
    unset($values['submit_lead_contact']);

    // Required validation
    foreach ($required_fields as $field) {
        if (empty($values[$field])) {
            $errors[$field] = ucfirst(str_replace("_", " ", $field)) . " is required.";
        }
    }

    // Email validation
    if (!empty($values['email']) && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email.";
    }
    

    // Phone validation
    if (!empty($values['phone']) && !preg_match('/^\d{3}-\d{3}-\d{4}$/', $values['phone'])) {
        $errors['phone'] = "Phone must be in format XXX-XXX-XXXX (e.g., 123-456-7890).";
    }

    if (!empty($values['mobile']) && !preg_match('/^\d{3}-\d{3}-\d{4}$/', $values['mobile'])) {
        $errors['mobile'] = "Mobile must be in format XXX-XXX-XXXX (e.g., 123-456-7890).";
    }

    // ZIP Validation
    if (!empty($values['mailing_zip']) && !preg_match('/^[0-9]{5}$/', $values['mailing_zip'])) {
        $errors['mailing_zip'] = "Mailing Zip must be exactly 5 digits.";
    }
    if (!empty($values['shipping_zip']) && !preg_match('/^[0-9]{5}$/', $values['shipping_zip'])) {
        $errors['shipping_zip'] = "Shipping Zip must be exactly 5 digits.";
    }

    // If no errors -> process (e.g., save to DB)
    if (empty($errors)) {
        
        // Example: insert into DB
        $table = $wpdb->prefix . 'lead_contacts';
        $result = $wpdb->insert($table, $values);
        if($result)
        {
            unset($values);
            $icon ="success";
            $message ="Thank You. We will contact you soon.";
            toastAlert($icon,$message);
        }
        else
        {
            $icon ="error";
            $message ="Something went wrong!";
            toastAlert($icon,$message);
        }
        
    }
}

?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card p-4">
                <h2>Lead Contact</h2>
                <form method="POST" novalidate>

                    <!-- Row 1 -->
                    <div class="row mb-3">
                    <div class="col-md-2">
                        <label class="form-label">Salutation *</label>
                        <select class="form-control" name="salutation">
                        <option <?= ($values['salutation']??'')=="Mr."?'selected':''; ?>>Mr.</option>
                        <option <?= ($values['salutation']??'')=="Mrs."?'selected':''; ?>>Mrs.</option>
                        <option <?= ($values['salutation']??'')=="Ms."?'selected':''; ?>>Ms.</option>
                        <option <?= ($values['salutation']??'')=="Dr."?'selected':''; ?>>Dr.</option>
                        </select>
                        <div class="text-danger"><?= $errors['salutation']??'' ?></div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">First Name *</label>
                        <input type="text" class="form-control" name="first_name" placeholder="First Name" value="<?= htmlspecialchars($values['first_name']??'') ?>">
                        <div class="text-danger"><?= $errors['first_name']??'' ?></div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Middle Name</label>
                        <input type="text" class="form-control" name="middle_name" placeholder="Middle Name" value="<?= htmlspecialchars($values['middle_name']??'') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Last Name *</label>
                        <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="<?= htmlspecialchars($values['last_name']??'') ?>">
                        <div class="text-danger"><?= $errors['last_name']??'' ?></div>
                    </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" name="email" placeholder="Email" value="<?= htmlspecialchars($values['email']??'') ?>">
                        <div class="text-danger"><?= $errors['email']??'' ?></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Secondary Email</label>
                        <input type="email" class="form-control" name="secondary_email" placeholder="Secondary Email" value="<?= htmlspecialchars($values['secondary_email']??'') ?>">
                        <div class="text-danger"><?= $errors['secondary_email']??'' ?></div>
                    </div>
                    </div>

                    <!-- Row 3 -->
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Phone *</label>
                        <input type="tel" id="dsk_phone" pattern="\d{3}-\d{3}-\d{4}" placeholder="Phone" class="form-control" name="phone" value="<?= htmlspecialchars($values['phone']??'') ?>">
                        <div class="text-danger"><?= $errors['phone']??'' ?></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fax</label>
                        <input type="text" class="form-control" name="fax" placeholder="Fax" value="<?= htmlspecialchars($values['fax']??'') ?>">
                    </div>
                    </div>

                    <!-- Row 4 -->
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Mobile *</label>
                        <input type="tel" id="dsk_mobile" placeholder="Mobile" pattern="\d{3}-\d{3}-\d{4}" class="form-control" name="mobile" value="<?= htmlspecialchars($values['mobile']??'') ?>">
                        <div class="text-danger"><?= $errors['mobile']??'' ?></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Department *</label>
                        <input type="text" class="form-control" name="department" placeholder="Department" value="<?= htmlspecialchars($values['department']??'') ?>">
                        <div class="text-danger"><?= $errors['department']??'' ?></div>
                    </div>
                    </div>

                    <!-- Row 5 -->
                    <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Title *</label>
                        <input type="text" class="form-control" name="title" placeholder="Title" value="<?= htmlspecialchars($values['title']??'') ?>">
                        <div class="text-danger"><?= $errors['title']??'' ?></div>
                    </div>
                    </div>

                    <!-- Contact Owner -->
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Contact Owner *</label>
                        <input type="text" class="form-control" name="contact_owner" placeholder="Contact Owner" value="<?= htmlspecialchars($values['contact_owner']??'') ?>">
                        <div class="text-danger"><?= $errors['contact_owner']??'' ?></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contact Name *</label>
                        <input type="text" class="form-control" name="contact_name" placeholder="Contact Name" value="<?= htmlspecialchars($values['contact_name']??'') ?>">
                        <div class="text-danger"><?= $errors['contact_name']??'' ?></div>
                    </div>
                    </div>

                    <!-- Application -->
                    <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Application</label>
                        <input type="text" class="form-control" name="application" placeholder="Application" value="<?= htmlspecialchars($values['application']??'') ?>">
                    </div>
                    </div>

                    <!-- Mailing Address -->
                    <h5 class="mt-4">Mailing Address</h5>
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Street *</label>
                        <input type="text" class="form-control" name="mailing_street" placeholder="Street" value="<?= htmlspecialchars($values['mailing_street']??'') ?>">
                        <div class="text-danger"><?= $errors['mailing_street']??'' ?></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City *</label>
                        <input type="text" class="form-control" name="mailing_city" placeholder="City" value="<?= htmlspecialchars($values['mailing_city']??'') ?>">
                        <div class="text-danger"><?= $errors['mailing_city']??'' ?></div>
                    </div>
                    </div>
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">State *</label>
                        <input type="text" class="form-control" name="mailing_state" placeholder="State" value="<?= htmlspecialchars($values['mailing_state']??'') ?>">
                        <div class="text-danger"><?= $errors['mailing_state']??'' ?></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Zip *</label>
                        <input type="tel" pattern="[0-9]{5}" onkeypress="if(this.value.length==5) return false;" class="form-control" name="mailing_zip" placeholder="Zip" value="<?= htmlspecialchars($values['mailing_zip']??'') ?>">
                        <div class="text-danger"><?= $errors['mailing_zip']??'' ?></div>
                    </div>
                    </div>
                    <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Country *</label>
                        <input type="text" class="form-control" name="mailing_country" placeholder="Country" value="<?= htmlspecialchars($values['mailing_country']??'') ?>">
                        <div class="text-danger"><?= $errors['mailing_country']??'' ?></div>
                    </div>
                    </div>

                    <!-- Shipping Address -->
                    <h5 class="mt-4">Shipping Address</h5>
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Address *</label>
                        <input type="text" class="form-control" name="shipping_address" placeholder="Address" value="<?= htmlspecialchars($values['shipping_address']??'') ?>">
                        <div class="text-danger"><?= $errors['shipping_address']??'' ?></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City *</label>
                        <input type="text" class="form-control" name="shipping_city" placeholder="City" value="<?= htmlspecialchars($values['shipping_city']??'') ?>">
                        <div class="text-danger"><?= $errors['shipping_city']??'' ?></div>
                    </div>
                    </div>
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">State *</label>
                        <input type="text" class="form-control" name="shipping_state" placeholder="State" value="<?= htmlspecialchars($values['shipping_state']??'') ?>">
                        <div class="text-danger"><?= $errors['shipping_state']??'' ?></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Zip *</label>
                        <input type="tel" pattern="[0-9]{5}" onkeypress="if(this.value.length==5) return false;" class="form-control" name="shipping_zip" placeholder="Zip" value="<?= htmlspecialchars($values['shipping_zip']??'') ?>">
                        <div class="text-danger"><?= $errors['shipping_zip']??'' ?></div>
                    </div>
                    </div>
                    <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Country *</label>
                        <input type="text" class="form-control" name="shipping_country" placeholder="Country" value="<?= htmlspecialchars($values['shipping_country']??'') ?>">
                        <div class="text-danger"><?= $errors['shipping_country']??'' ?></div>
                    </div>
                    </div>

                    <!-- Preferences -->
                    <h5 class="mt-4">Preferences</h5>
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Preferred Shipper</label>
                        <input type="text" class="form-control" name="preferred_shipper" placeholder="Preferred Shipper" value="<?= htmlspecialchars($values['preferred_shipper']??'') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preferred Shipper Account</label>
                        <input type="text" class="form-control" name="preferred_shipper_account" placeholder="Preferred Shipper Account" value="<?= htmlspecialchars($values['preferred_shipper_account']??'') ?>">
                    </div>
                    </div>
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Shipment Payment Option</label>
                        <input type="text" class="form-control" name="shipment_payment_option" placeholder="Shipment Payment Option" value="<?= htmlspecialchars($values['shipment_payment_option']??'') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preferred Delivery</label>
                        <input type="text" class="form-control" name="preferred_delivery" placeholder="Preferred Delivery" value="<?= htmlspecialchars($values['preferred_delivery']??'') ?>">
                    </div>
                    </div>
                    <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Special Handling</label>
                        <textarea name="special_handling" class="form-control" placeholder="Special Handling"><?= htmlspecialchars($values['special_handling']??'') ?></textarea>
                    </div>
                    </div>

                    <!-- Created/Modified -->
                    <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Created By *</label>
                        <input type="text" class="form-control" name="created_by" placeholder="Created By" value="<?= htmlspecialchars($values['created_by']??'') ?>">
                        <div class="text-danger"><?= $errors['created_by']??'' ?></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Modified By *</label>
                        <input type="text" class="form-control" name="modified_by" placeholder="Modified By" value="<?= htmlspecialchars($values['modified_by']??'') ?>">
                        <div class="text-danger"><?= $errors['modified_by']??'' ?></div>
                    </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" name="submit_lead_contact" class="btn btn-success">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>


<script src="<?php echo esc_url(plugins_url('../assets/js/bootstrap.bundle.min.js', __FILE__)); ?>"></script>
<script src="<?php echo esc_url(plugins_url('../assets/js/frontend.js', __FILE__)); ?>"></script>

