<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$staff_id = $_SESSION['staff_id'];

// Update logged in user account
if (isset($_POST['update_staff_account'])) {
    $name = $_POST['name'];
    $staff_id = $_SESSION['staff_id'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $sex  = $_POST['sex'];

    $profile_pic  = $_FILES["profile_pic"]["name"];
    $allowed_extensions = ['jpg', 'jpeg', 'png'];
    
    if ($profile_pic != "") {
        $ext = strtolower(pathinfo($profile_pic, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed_extensions)) {
            $err = "Only JPG and PNG files are allowed!";
        } else {
            $new_file_name = time() . "_" . $profile_pic;
            move_uploaded_file($_FILES["profile_pic"]["tmp_name"], "../admin/dist/img/" . $new_file_name);
            
            $profile_pic = $new_file_name;

            $query = "UPDATE iB_staff SET name=?, phone=?, email=?, sex=?, profile_pic=? WHERE staff_id=?";
            $stmt = $mysqli->prepare($query);
            $rc = $stmt->bind_param('sssssi', $name, $phone, $email, $sex, $profile_pic, $staff_id);
            $stmt->execute();

            if ($stmt) {
                $success = "Staff Account Updated Successfully";
            } else {
                $err = "Please Try Again Later";
            }
        }
    } else {
        $query = "UPDATE iB_staff SET name=?, phone=?, email=?, sex=? WHERE staff_id=?";
        $stmt = $mysqli->prepare($query);
        $rc = $stmt->bind_param('ssssi', $name, $phone, $email, $sex, $staff_id);
        $stmt->execute();

        if ($stmt) {
            $success = "Staff Account Updated Successfully";
        } else {
            $err = "Please Try Again Later";
        }
    }
}

// Change password
if (isset($_POST['change_staff_password'])) {
    $new_password = sha1(md5($_POST['new_password']));
    $staff_id = $_SESSION['staff_id'];

    $query = "UPDATE iB_staff SET password=? WHERE staff_id=?";
    $stmt = $mysqli->prepare($query);
    $rc = $stmt->bind_param('si', $new_password, $staff_id);
    $stmt->execute();

    if ($stmt) {
        $success = "Staff Password Updated";
    } else {
        $err = "Please Try Again Later";
    }
}
?>

<!DOCTYPE html>
<html>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<?php include("dist/_partials/head.php"); ?>

<!-- ✅ Font Awesome for eye icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">
    <?php include("dist/_partials/nav.php"); ?>
    <?php include("dist/_partials/sidebar.php"); ?>

    <div class="content-wrapper">
        <?php
        $staff_id = $_SESSION['staff_id'];
        $ret = "SELECT * FROM iB_staff WHERE staff_id = ?";
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('i', $staff_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_object()) {
            $profile_picture = $row->profile_pic == '' 
                ? "<img class='img-fluid' src='../admin/dist/img/user_icon.png' alt='User profile picture'>"
                : "<img class='img-fluid' src='../admin/dist/img/$row->profile_pic' alt='User profile picture'>";
        ?>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1><?php echo $row->name; ?> Profile</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card card-purple card-outline">
                            <div class="card-body box-profile text-center">
                                <?php echo $profile_picture; ?>
                                <h3 class="profile-username text-center"><?php echo $row->name; ?></h3>
                                <p class="text-muted text-center">Staff @iBanking</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item"><a class="nav-link active" href="#update_Profile" data-toggle="tab">Update Profile</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#Change_Password" data-toggle="tab">Change Password</a></li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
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
                                            <div class="form-group">
                                                <label>Gender</label>
                                                <select class="form-control" name="sex">
                                                    <option>Male</option>
                                                    <option>Female</option>
                                                </select>
                                            </div>
                                            <button type="submit" name="update_staff_account" class="btn btn-outline-success">Update Account</button>
                                        </form>
                                    </div>

                                    <div class="tab-pane" id="Change_Password">
                                        <form method="post" id="changePasswordForm">
                                            <div class="form-group">
                                                <label>New Password</label>
                                                <div class="input-group">
                                                    <input type="password" name="new_password" class="form-control" id="inputNewPassword" required>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">
                                                            <i class="fas fa-eye toggle-password" toggle="#inputNewPassword" style="cursor:pointer;"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>Confirm New Password</label>
                                                <div class="input-group">
                                                    <input type="password" name="confirm_password" class="form-control" id="inputConfirmPassword" required>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">
                                                            <i class="fas fa-eye toggle-password" toggle="#inputConfirmPassword" style="cursor:pointer;"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div id="passwordError" class="text-danger"></div>
                                            </div>
                                            <button type="submit" name="change_staff_password" class="btn btn-outline-success">Change Password</button>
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

<script>
    // Phone validation
    document.getElementById('updateProfileForm').addEventListener('submit', function(event) {
        var phoneInput = document.getElementById('inputPhone');
        var phoneError = document.getElementById('phoneError');
        var phoneRegex = /^\d{10}$/;

        if (!phoneRegex.test(phoneInput.value)) {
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

    // Password match validation
    document.getElementById('changePasswordForm').addEventListener('submit', function(event) {
        var newPasswordInput = document.getElementById('inputNewPassword');
        var confirmPasswordInput = document.getElementById('inputConfirmPassword');
        var passwordError = document.getElementById('passwordError');

        if (newPasswordInput.value !== confirmPasswordInput.value) {
            passwordError.textContent = "New password and confirm password do not match.";
            event.preventDefault();
        } else {
            passwordError.textContent = "";
        }
    });

    // ✅ Toggle password visibility
    $(document).on("click", ".toggle-password", function() {
        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr("toggle"));
        if (input.attr("type") === "password") {
            input.attr("type", "text");
        } else {
            input.attr("type", "password");
        }
    });
</script>
</body>
</html>
