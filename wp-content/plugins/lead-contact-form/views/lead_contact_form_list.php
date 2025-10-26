<?php
global $wpdb;
global $table_prefix;
?>

<link rel="stylesheet" href="<?php echo esc_url(plugins_url('../assets/css/bootstrap.min.css', __FILE__)); ?>">
<link rel="stylesheet" href="<?php echo esc_url(plugins_url('../assets/css/dataTables.bootstrap5.css', __FILE__)); ?>">
<script src="<?php echo esc_url(plugins_url('../assets/js/sweetalert2.js', __FILE__)); ?>"></script>

<?php
$table = $table_prefix . 'lead_contacts';
$sql = "SELECT * FROM $table";
$lead_contacts_result = $wpdb->get_results($sql);

if (isset($_POST['delete_id'])) {
    $id = $_REQUEST['delete_id'];
    $tableName = $table_prefix . 'lead_contacts';
    $result = $wpdb->delete($tableName, array('id' => $id));
    wp_reset_query();
    $lead_contacts_result = $wpdb->get_results($sql);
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


?>

<section class="mt-4">
    <div class="container-fluid"> <!-- full width container -->
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0" style="max-width: 100%;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                        <h5 class="mb-0">📇 Lead Contacts</h5>
                        <p>Shortcode : [lead-contact-form-short-code]</p>
                        </div>
                        <button id="exportBtn" class="btn btn-success mb-3">Export as Excel</button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered table-striped table-hover align-middle mb-0 w-100">
                                <thead class="table-dark text-nowrap">
                                    <tr>
                                        <th>Sl</th>
                                        <th>Salutation</th>
                                        <th>First Name</th>
                                        <th>Middle Name</th>
                                        <th>Last Name</th>
                                        <th>Email</th>
                                        <th>Secondary Email</th>
                                        <th>Phone</th>
                                        <th>Fax</th>
                                        <th>Mobile</th>
                                        <th>Department</th>
                                        <th>Title</th>
                                        <th>Contact Owner</th>
                                        <th>Contact Name</th>
                                        <th>Application</th>
                                        <th>Mailing Street</th>
                                        <th>Mailing City</th>
                                        <th>Mailing State</th>
                                        <th>Mailing Zip</th>
                                        <th>Mailing Country</th>
                                        <th>Application</th>
                                        <th>Shipping Address</th>
                                        <th>Shipping City</th>
                                        <th>Shipping State</th>
                                        <th>Shipping Zip</th>
                                        <th>Shipping Country</th>
                                        <th>Preferred Shipper Account</th>
                                        <th>Preferred Shipper</th>
                                        <th>Shipment Payment Option</th>
                                        <th>Special Handling</th>
                                        <th>Preferred Delivery</th>
                                        <th>Created By</th>
                                        <th>Modified By</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ( !empty($lead_contacts_result) ) : ?>
                                        <?php foreach ($lead_contacts_result as $key => $list): ?>
                                            <tr>
                                                <td><?= $key + 1 ?></td>
                                                <td><?= esc_html($list->salutation ?? '') ?></td>
                                                <td><?= esc_html($list->first_name ?? '') ?></td>
                                                <td><?= esc_html($list->middle_name ?? '') ?></td>
                                                <td><?= esc_html($list->last_name ?? '') ?></td>
                                                <td><?= esc_html($list->email ?? '') ?></td>
                                                <td><?= esc_html($list->secondary_email ?? '') ?></td>
                                                <td><?= esc_html($list->phone ?? '') ?></td>
                                                <td><?= esc_html($list->fax ?? '') ?></td>
                                                <td><?= esc_html($list->mobile ?? '') ?></td>
                                                <td><?= esc_html($list->department ?? '') ?></td>
                                                <td><?= esc_html($list->title ?? '') ?></td>
                                                <td><?= esc_html($list->contact_owner ?? '') ?></td>
                                                <td><?= esc_html($list->contact_name ?? '') ?></td>
                                                <td><?= esc_html($list->application ?? '') ?></td>
                                                <td><?= esc_html($list->mailing_street ?? '') ?></td>
                                                <td><?= esc_html($list->mailing_city ?? '') ?></td>
                                                <td><?= esc_html($list->mailing_state ?? '') ?></td>
                                                <td><?= esc_html($list->mailing_zip ?? '') ?></td>
                                                <td><?= esc_html($list->mailing_country ?? '') ?></td>
                                                <td><?= esc_html($list->application ?? '') ?></td>
                                                <td><?= esc_html($list->shipping_address ?? '') ?></td>
                                                <td><?= esc_html($list->shipping_city ?? '') ?></td>
                                                <td><?= esc_html($list->shipping_state ?? '') ?></td>
                                                <td><?= esc_html($list->shipping_zip ?? '') ?></td>
                                                <td><?= esc_html($list->shipping_country ?? '') ?></td>
                                                <td><?= esc_html($list->preferred_shipper_account ?? '') ?></td>
                                                <td><?= esc_html($list->preferred_shipper ?? '') ?></td>
                                                <td><?= esc_html($list->shipment_payment_option ?? '') ?></td>
                                                <td><?= esc_html($list->special_handling ?? '') ?></td>
                                                <td><?= esc_html($list->preferred_delivery ?? '') ?></td>
                                                <td><?= esc_html($list->created_by ?? '') ?></td>
                                                <td><?= esc_html($list->modified_by ?? '') ?></td>
                                                <td><?= esc_html($list->created_at ?? '') ?></td>
                                                <td><?= esc_html($list->updated_at ?? '') ?></td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <form action="" method="post" onsubmit="return confirm('Are you sure to delete?')" style="display:inline;">
                                                            <input type="hidden" name="delete_id" value="<?= $list->id ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                     <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<script src="<?php echo esc_url(plugins_url('../assets/js/jquery-3.7.1.js', __FILE__)); ?>"></script>
<script src="<?php echo esc_url(plugins_url('../assets/js/bootstrap.bundle.min.js', __FILE__)); ?>"></script>
<script src="<?php echo esc_url(plugins_url('../assets/js/dataTables.js', __FILE__)); ?>"></script>
<script src="<?php echo esc_url(plugins_url('../assets/js/dataTables.bootstrap5.js', __FILE__)); ?>"></script>
<script src="<?php echo esc_url(plugins_url('../assets/js/xlsx.full.min.js', __FILE__)); ?>"></script>
<script src="<?php echo esc_url(plugins_url('../assets/js/backend.js', __FILE__)); ?>"></script>