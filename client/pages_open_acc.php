<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$client_id = $_SESSION['client_id'];

// Register new account
if (isset($_POST['open_account'])) {
    // Retrieve input data
    $acc_name = $_POST['acc_name'];
    $account_number = $_POST['account_number'];
    $acc_type = $_POST['acc_type'];
    $acc_rates = $_POST['acc_rates'];
    $acc_status = $_POST['acc_status'];
    $acc_amount = $_POST['acc_amount'];
    $client_id  = $_SESSION['client_id'];
    $client_name = $_POST['client_name'];
    $client_phone = $_POST['client_phone'];
    $client_number = $_POST['client_number'];
    $client_email  = $_POST['client_email'];
    $client_adr  = $_POST['client_adr'];
    $adhar_number = $_POST['adhar_number'];  
    $pancard_number = $_POST['pancard_number'];
    $adhar_image = $_FILES['adhar_image'];
    $pancard_image = $_FILES['pancard_image'];
    $gallery_image = $_FILES['gallery_image'];
    $other_image = $_FILES['other_image'];

    // File Upload Handling
    function uploadFile($file, $allowed_types, $folder = "../uploads/") {
        if (isset($file) && $file['error'] == 0) {
            $file_type = mime_content_type($file['tmp_name']);
            if (!in_array($file_type, $allowed_types)) {
                return false;
            }
            $target_file = $folder . basename($file['name']);
            move_uploaded_file($file['tmp_name'], $target_file);
            return $target_file;
        }
        return null;
    }

    $adhar_image = uploadFile($adhar_image, ['image/jpeg', 'image/png']);
    $pancard_image = uploadFile($pancard_image, ['image/jpeg', 'image/png']);
    $gallery_image = uploadFile($gallery_image, ['image/jpeg', 'image/png']);
    $other_image = uploadFile($other_image, ['image/jpeg', 'image/png', 'application/pdf']);

    if (!$adhar_image || !$pancard_image || !$gallery_image) {
        $err = "Please upload only JPG or PNG images for Aadhaar, PAN, and Gallery images.";
    } else {
        // Check for duplicate Aadhaar or PAN
        $check_query = "SELECT * FROM iB_bankaccounts WHERE adhar_number = ? OR pancard_number = ?";
        $stmt_check = $mysqli->prepare($check_query);
        $stmt_check->bind_param('ss', $adhar_number, $pancard_number);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();

        if ($res_check->num_rows > 0) {
            $err = "Aadhaar or PAN card number already exists. Please try with a different number.";
        } else {
            // Insert data into database
            $query = "INSERT INTO iB_bankAccounts (acc_name, account_number, acc_type, acc_rates, acc_status, acc_amount, client_id, client_name, client_phone, client_number, client_email, client_adr, adhar_number, pancard_number, adhar_image, pancard_image, gallery_image, other_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param('ssssssssssssssssss', $acc_name, $account_number, $acc_type, $acc_rates, $acc_status, $acc_amount, $client_id, $client_name, $client_phone, $client_number, $client_email, $client_adr, $adhar_number, $pancard_number, $adhar_image, $pancard_image, $gallery_image, $other_image);

            if ($stmt->execute()) {
                $success = "iBank Account Opened Successfully!";
            } else {
                $err = "Please try again or try later.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<?php include("dist/_partials/head.php"); ?>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <?php include("dist/_partials/nav.php"); ?>
    <!-- Main Sidebar Container -->
    <?php include("dist/_partials/sidebar.php"); ?>

    <!-- Content Wrapper -->
    <?php
    $ret = "SELECT * FROM iB_clients WHERE client_id = ? ";
    $stmt = $mysqli->prepare($ret);
    $stmt->bind_param('i', $client_id);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_object()) {
    ?>
    <div class="content-wrapper">

        <!-- Content Header -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Open <?php echo $row->name; ?> iBanking Account</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="pages_dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="pages_open_acc.php">iBanking Accounts</a></li>
                            <li class="breadcrumb-item active"><?php echo $row->name; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-purple">
                            <div class="card-header">
                                <h3 class="card-title">Fill All Fields</h3>
                            </div>

                            <form method="post" enctype="multipart/form-data" role="form">
                                <div class="card-body">

                                    <!-- Client Details -->
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Client Name</label>
                                            <input type="text" readonly name="client_name" value="<?php echo $row->name; ?>" required class="form-control">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Client Number</label>
                                            <input type="text" readonly name="client_number" value="<?php echo $row->client_number; ?>" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 form-group">
                                            <label>Client Phone Number</label>
                                            <input type="text" readonly name="client_phone" value="<?php echo $row->phone; ?>" required class="form-control">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Client Email</label>
                                            <input type="email" readonly name="client_email" value="<?php echo $row->email; ?>" required class="form-control">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Client Address</label>
                                            <input type="text" name="client_adr" readonly value="<?php echo $row->address; ?>" required class="form-control">
                                        </div>
                                    </div>

                                    <!-- Bank Account Details -->
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>iBank Account Type</label>
                                            <select class="form-control" name="acc_type" required>
                                                <option value="">Select Account Type</option>
                                                <?php
                                                $ret = "SELECT * FROM iB_Acc_types ORDER BY RAND()";
                                                $stmt_acc = $mysqli->prepare($ret);
                                                $stmt_acc->execute();
                                                $res_acc = $stmt_acc->get_result();
                                                while ($row_acc = $res_acc->fetch_object()) {
                                                    echo '<option value="'.$row_acc->name.'">'.$row_acc->name.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Account Type Rates (%)</label>
                                            <input type="text" name="acc_rates" readonly class="form-control">
                                        </div>
                                        <div class="col-md-6 form-group" style="display:none">
                                            <label>Account Status</label>
                                            <input type="text" name="acc_status" value="Active" readonly class="form-control">
                                        </div>
                                        <div class="col-md-6 form-group" style="display:none">
                                            <label>Account Amount</label>
                                            <input type="text" name="acc_amount" value="0" readonly class="form-control">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Account Holder Name</label>
                                            <input type="text" name="acc_name" required class="form-control" oninput="validateName()" placeholder="Enter Account Holder's Name">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Account Number</label>
                                            <?php $length = 12; $_accnumber = substr(str_shuffle('0123456789'), 1, $length); ?>
                                            <input type="text" readonly name="account_number" value="<?php echo $_accnumber; ?>" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Aadhaar Card Number</label>
<input type="text" id="adhar_number" name="adhar_number" maxlength="12" required class="form-control" placeholder="Enter 12-digit Aadhaar Number" oninput="validateAadhaar(this)">
                                            <span id="aadhaar-error" style="color:red;font-size:13px;display:none;">Aadhaar must be exactly 12 digits.</span>
                                                                               </div>
                                        <div class="col-md-6 form-group">
                                            <label>Pan Card Number</label>
<input type="text" id="pancard_number" name="pancard_number" maxlength="10" required class="form-control" placeholder="Enter PAN Card Number" oninput="validatePan(this)">
                                            <span id="pan-error" style="color:red;font-size:13px;display:none;">PAN must be 10 characters (e.g., ABCDE1234F).</span> <!-- ✅ NEW -->
                                                                                </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 form-group">
    <label>Aadhaar Card Image</label>
    <input type="file" name="adhar_image" id="adhar_image" accept="image/jpeg, image/png" class="form-control" required onchange="validateFile(this)">
    <!-- ✅ NEW ERROR MESSAGE -->
    <span id="adhar-error" style="color:red;font-size:13px;display:none;">Only JPG or PNG files allowed.</span>
</div>
                                        <!-- PAN Image -->
<div class="col-md-6 form-group">
    <label>Pan Card Image</label>
    <input type="file" name="pancard_image" id="pancard_image" accept="image/jpeg, image/png" class="form-control" required onchange="validateFile(this)">
    <!-- ✅ NEW ERROR MESSAGE -->
    <span id="panimg-error" style="color:red;font-size:13px;display:none;">Only JPG or PNG files allowed.</span>
</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 form-group">
    <label>Client Image for Gallery</label>
    <input type="file" name="gallery_image" id="gallery_image" accept="image/jpeg, image/png" class="form-control" required onchange="validateFile(this)">
    <!-- ✅ NEW ERROR MESSAGE -->
    <span id="gallery-error" style="color:red;font-size:13px;display:none;">Only JPG or PNG files allowed.</span>
</div>
                                        <!-- Address Proof -->
<div class="col-md-6 form-group">
    <label>Address Proof (Light/Gas/Bill)</label>
    <input type="file" name="other_image" id="other_image" accept="image/jpeg, image/png, application/pdf" class="form-control" multiple required onchange="validateFile(this)">
    <!-- ✅ NEW ERROR MESSAGE -->
    <span id="other-error" style="color:red;font-size:13px;display:none;">Only JPG, PNG, or PDF files allowed.</span>
</div>
                                    </div>

                                </div>
                                <div class="card-footer">
                                    <button type="submit" name="open_account" class="btn btn-success">Open iBanking Account</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php } ?>

    <?php include("dist/_partials/footer.php"); ?>
</div>

<!-- Scripts -->
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script>
    $(document).ready(function() {
        bsCustomFileInput.init();
    });

    function validateName() {
        var nameInput = document.querySelector('input[name="acc_name"]');
        var regex = /^[A-Za-z\s]+$/;
        if (!regex.test(nameInput.value)) {
            nameInput.setCustomValidity("Only letters and spaces allowed.");
        } else {
            nameInput.setCustomValidity("");
        }
    }

    // ✅ NEW FUNCTION for real-time Aadhaar validation
    function validateAadhaar(input) {
        let error = document.getElementById("aadhaar-error");
        let regex = /^\d{12}$/;
        if (!regex.test(input.value)) {
            input.setCustomValidity("Aadhaar must be exactly 12 digits.");
            error.style.display = "block";
        } else {
            input.setCustomValidity("");
            error.style.display = "none";
        }
    }

     // ✅ NEW PAN validation (real-time)
    function validatePan(input) {
        let error = document.getElementById("pan-error");
        let regex = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
        if (!regex.test(input.value)) {
            input.setCustomValidity("Invalid PAN format (ABCDE1234F).");
            error.style.display = "block";
        } else {
            input.setCustomValidity("");
            error.style.display = "none";
        }
    }

    function validateFile(input) {
    let file = input.files[0];
    if (!file) return; // no file selected

    let allowedImageTypes = ["image/jpeg", "image/png"];
    let allowedOtherTypes = ["image/jpeg", "image/png", "application/pdf"];

    let errorSpan = document.getElementById(input.id + "-error");

    if (input.id === "other_image") {
        if (!allowedOtherTypes.includes(file.type)) {
            input.value = ""; // reset invalid file
            errorSpan.style.display = "block";
        } else {
            errorSpan.style.display = "none";
        }
    } else {
        if (!allowedImageTypes.includes(file.type)) {
            input.value = ""; // reset invalid file
            errorSpan.style.display = "block";
        } else {
            errorSpan.style.display = "none";
        }
    }
}
</script>
</body>
</html>
