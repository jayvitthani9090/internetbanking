<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

// ======================
// UPDATE LOGGED-IN USER ACCOUNT
// ======================
if (isset($_POST['update_account'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];

    $query = "UPDATE iB_admin SET name=?, email=?, number=? WHERE admin_id=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sssi', $name, $email, $number, $admin_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $success = "Account Updated Successfully!";
    } else {
        $err = "No changes made or update failed.";
    }
    $stmt->close();
}

// ======================
// CHANGE PASSWORD
// ======================
if (isset($_POST['change_password'])) {
    $new_password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password != $confirm_password) {
        $err = "New password and confirm password do not match.";
    } else {
        $password = sha1(md5($new_password));
        $query = "UPDATE iB_admin SET password=? WHERE admin_id=?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('si', $password, $admin_id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $success = "Password Updated Successfully!";
        } else {
            $err = "Password update failed.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <?php include("dist/_partials/head.php"); ?>
    <!-- Font Awesome for Eye Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">
    <?php include("dist/_partials/nav.php"); ?>
    <?php include("dist/_partials/sidebar.php"); ?>

    <div class="content-wrapper">
        <?php
        $ret = "SELECT * FROM iB_admin WHERE admin_id = ?";
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('i', $admin_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_object()) {
            $profile_picture = $row->profile_pic == ''
                ? "<img class='img-fluid' src='dist/img/user_icon.png' alt='User profile picture'>"
                : "<img class='img-fluid' src='dist/img/$row->profile_pic' alt='User profile picture'>";
        ?>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1><?php echo $row->name; ?> Profile</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="pages_dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="pages_account.php">Profile</a></li>
                            <li class="breadcrumb-item active"><?php echo $row->name; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-- ALERT MESSAGES -->
                <?php if(isset($success)){ ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php } ?>
                <?php if(isset($err)){ ?>
                    <div class="alert alert-danger"><?php echo $err; ?></div>
                <?php } ?>

                <div class="row">
                    <!-- Profile Image -->
                    <div class="col-md-3">
                        <div class="card card-purple card-outline">
                            <div class="card-body box-profile">
                                <div class="text-center"><?php echo $profile_picture; ?></div>
                                <h3 class="profile-username text-center"><?php echo $row->name; ?></h3>
                                <p class="text-muted text-center">@Admin iBanking</p>
                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item"><b>Email:</b> <a class="float-right"><?php echo $row->email; ?></a></li>
                                    <li class="list-group-item"><b>Number:</b> <a class="float-right"><?php echo $row->number; ?></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Account Forms -->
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
                                    <!-- UPDATE PROFILE FORM -->
                                    <div class="tab-pane active" id="update_Profile">
                                        <form method="post" class="form-horizontal">
                                            <div class="form-group row">
                                                <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="name" value="<?php echo $row->name; ?>" id="inputName" class="form-control" required readonly>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                                                <div class="col-sm-10">
                                                    <input type="email" name="email" required value="<?php echo $row->email; ?>" class="form-control" id="inputEmail">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="inputNumber" class="col-sm-2 col-form-label">Number</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" required name="number" value="<?php echo $row->number; ?>" id="inputNumber" readonly>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="offset-sm-2 col-sm-10">
                                                    <button name="update_account" type="submit" class="btn btn-outline-success">Update Account</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- CHANGE PASSWORD FORM -->
                                    <div class="tab-pane" id="Change_Password">
                                        <form method="post" class="form-horizontal">
                                            <div class="form-group row">
                                                <label for="newPass" class="col-sm-2 col-form-label">New Password</label>
                                                <div class="col-sm-10 input-group">
                                                    <input type="password" name="password" class="form-control" required id="newPass">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="fas fa-eye toggle-password" toggle="#newPass" style="cursor:pointer;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="confirmPass" class="col-sm-2 col-form-label">Confirm New Password</label>
                                                <div class="col-sm-10 input-group">
                                                    <input type="password" name="confirm_password" class="form-control" required id="confirmPass">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="fas fa-eye toggle-password" toggle="#confirmPass" style="cursor:pointer;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="offset-sm-2 col-sm-10">
                                                    <button type="submit" name="change_password" class="btn btn-outline-success">Change Password</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                </div> <!-- /.tab-content -->
                            </div> <!-- /.card-body -->
                        </div> <!-- /.card -->
                    </div> <!-- /.col -->
                </div> <!-- /.row -->
            </div> <!-- /.container-fluid -->
        </section>
        <?php } ?>
    </div> <!-- /.content-wrapper -->

    <?php include("dist/_partials/footer.php"); ?>
</div> <!-- ./wrapper -->

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>

<!-- Password Toggle Script -->
<script>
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
