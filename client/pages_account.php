<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$client_id = $_SESSION['client_id'];

// ================= Update client account =================
if (isset($_POST['update_client_account'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    if(strlen($phone) === 10 && ctype_digit($phone)) {
        $profile_pic = $_FILES["profile_pic"]["name"];
        $allowed_extensions = ['jpg','jpeg','png'];

        if($profile_pic != "") {
            $ext = strtolower(pathinfo($profile_pic, PATHINFO_EXTENSION));
            if(!in_array($ext, $allowed_extensions)) {
                $err = "Only JPG and PNG files are allowed!";
            } else {
                $new_file_name = time() . "_" . $profile_pic;
                move_uploaded_file($_FILES["profile_pic"]["tmp_name"], "../admin/dist/img/" . $new_file_name);
                $profile_pic = $new_file_name;

                $query = "UPDATE iB_clients SET name=?, phone=?, email=?, profile_pic=? WHERE client_id=?";
                $stmt = $mysqli->prepare($query);
                $stmt->bind_param('sssss', $name, $phone, $email, $profile_pic, $client_id);
                $stmt->execute();
                $success = "Client Account Updated Successfully";
            }
        } else {
            $query = "UPDATE iB_clients SET name=?, phone=?, email=? WHERE client_id=?";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param('ssss', $name, $phone, $email, $client_id);
            $stmt->execute();
            $success = "Client Account Updated Successfully";
        }
    } else {
        $err = "Invalid phone number. Please enter a 10-digit phone number.";
    }
}

// ================= Change Password =================
if (isset($_POST['change_client_password'])) {
    $password = sha1(md5($_POST['password']));
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $err = "New password and confirm password do not match.";
    } else {
        $query = "UPDATE iB_clients SET password=? WHERE client_id=?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('ss', $password, $client_id);
        $stmt->execute();
        $success = "Client Password Updated";
    }
}

// ================= Update KYC =================
if (isset($_POST['update_kyc'])) {
    $aadhaar = $_POST['aadhaar_number'];
    $pan = $_POST['pan_number'];

    // Aadhaar must be 12 digits
    if(!preg_match('/^[0-9]{12}$/', $aadhaar)) {
        $err = "Invalid Aadhaar Number. Must be 12 digits.";
    }
    // PAN must be 10 chars (e.g. ABCDE1234F)
    elseif(!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', $pan)) {
        $err = "Invalid PAN Number. Format: ABCDE1234F";
    } else {
        $query = "UPDATE iB_clients SET aadhaar_number=?, pan_number=? WHERE client_id=?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('sss', $aadhaar, $pan, $client_id);
        $stmt->execute();
        $success = "KYC Details Updated Successfully";
    }
}
?>
<!DOCTYPE html>
<html>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<?php include("dist/_partials/head.php"); ?>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">
    <?php include("dist/_partials/nav.php"); ?>
    <?php include("dist/_partials/sidebar.php"); ?>

    <div class="content-wrapper">
        <?php
        $ret = "SELECT * FROM iB_clients WHERE client_id = ?";
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('s', $client_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_object()) {
            $profile_picture = $row->profile_pic == '' 
                ? "<img class='img-fluid' src='../admin/dist/img/user_icon.png' alt='User profile picture'>"
                : "<img class='img-fluid' src='../admin/dist/img/$row->profile_pic' alt='User profile picture'>";
        ?>
        <section class="content-header">
            <div class="container-fluid">
                <h1><?php echo $row->name; ?> Profile</h1>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- Profile Picture -->
                    <div class="col-md-3">
                        <div class="card card-purple card-outline text-center">
                            <?php echo $profile_picture; ?>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item"><a class="nav-link active" href="#update_Profile" data-toggle="tab">Update Profile</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#Change_Password" data-toggle="tab">Change Password</a></li>
                                    <!-- <li class="nav-item"><a class="nav-link" href="#Identity_Details" data-toggle="tab">KYC</a></li> -->
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    
                                    <!-- Update Profile -->
                                    <div class="tab-pane active" id="update_Profile">
                                        <form method="post" enctype="multipart/form-data" id="updateProfileForm">
                                            <div class="form-group">
                                                <label>Name</label>
                                                <input type="text" name="name" readonly class="form-control" value="<?php echo $row->name; ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="email" name="email" required class="form-control" value="<?php echo $row->email; ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>Phone</label>
                                                <input type="text" name="phone" required class="form-control" value="<?php echo $row->phone; ?>" id="inputPhone">
                                                <div id="phoneError" class="text-danger"></div>
                                            </div>
                                            <div class="form-group">
                                                <label>Profile Picture (JPG/PNG only)</label>
                                                <input type="file" name="profile_pic" class="form-control" id="profilePicInput">
                                                <div id="fileError" class="text-danger"></div>
                                            </div>
                                            <button type="submit" name="update_client_account" class="btn btn-outline-success">Update Account</button>
                                        </form>
                                    </div>

                                    <!-- Change Password -->
                                    <div class="tab-pane" id="Change_Password">
    <form method="post" id="changePasswordForm">
        <div class="form-group position-relative">
            <label>New Password</label>
            <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" required>
                <span class="input-group-text" onclick="togglePassword('password', this)" style="cursor:pointer;">
                    <i class="fa fa-eye"></i>
                </span>
            </div>
        </div>

        <div class="form-group position-relative">
            <label>Confirm New Password</label>
            <div class="input-group">
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                <span class="input-group-text" onclick="togglePassword('confirm_password', this)" style="cursor:pointer;">
                    <i class="fa fa-eye"></i>
                </span>
            </div>
        </div>

        <button type="submit" name="change_client_password" class="btn btn-outline-success">Change Password</button>
    </form>
</div>

                                    <!-- Aadhaar & PAN (KYC) -->
                                    <div class="tab-pane" id="Identity_Details">
                                        <form method="post">
                                            <div class="form-group">
                                                <label>Aadhaar Number</label>
                                                <input type="text" name="aadhaar_number" class="form-control" 
                                                       value="<?php echo isset($row->aadhaar_number) ? $row->aadhaar_number : ''; ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>PAN Number</label>
                                                <input type="text" name="pan_number" class="form-control" 
                                                       value="<?php echo isset($row->pan_number) ? $row->pan_number : ''; ?>">
                                            </div>
                                            </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php } ?>
    </div>

    <?php include("dist/_partials/footer.php"); ?>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
// JS validation for Profile Update
document.getElementById('updateProfileForm').addEventListener('submit', function(event) {
    var phoneInput = document.getElementById('inputPhone');
    var phoneError = document.getElementById('phoneError');
    if(!/^\d{10}$/.test(phoneInput.value)) {
        phoneError.textContent = "Phone number should be exactly 10 digits.";
        event.preventDefault();
    } else {
        phoneError.textContent = "";
    }

    var profileInput = document.getElementById('profilePicInput');
    var fileError = document.getElementById('fileError');
    if(profileInput.value) {
        var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
        if(!allowedExtensions.exec(profileInput.value)) {
            fileError.textContent = "Only JPG and PNG files are allowed!";
            event.preventDefault();
        } else {
            fileError.textContent = "";
        }
    }
});

function togglePassword(inputId, el) {
    const input = document.getElementById(inputId);
    const icon = el.querySelector("i");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>
</body>
</html>
