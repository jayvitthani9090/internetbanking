<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

// Register new account
if (isset($_POST['create_staff_account'])) {
    $name = $_POST['name'];
    $staff_number = $_POST['staff_number'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = sha1(md5($_POST['password']));
    $sex  = $_POST['sex'];
    $dob  = $_POST['dob'];
    $doj  = $_POST['doj'];

    $profile_pic  = $_FILES["profile_pic"]["name"];
    $profile_ext = strtolower(pathinfo($profile_pic, PATHINFO_EXTENSION));

    $adharcard_img  = $_FILES["adharcard_img"]["name"];
    $adhar_ext = strtolower(pathinfo($adharcard_img, PATHINFO_EXTENSION));

    $allowed_ext = ['jpg', 'jpeg', 'png'];

    $dobDate = new DateTime($dob);
    $dojDate = new DateTime($doj);

    if (!in_array($profile_ext, $allowed_ext)) {
        $err = "Only JPG and PNG formats are allowed for profile picture.";
    } elseif (!in_array($adhar_ext, $allowed_ext)) {
        $err = "Only JPG and PNG formats are allowed for Aadhaar card image.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $err = "Staff name should contain only letters and spaces.";
    } elseif ($sex == "" || $sex == "Select Gender") {
        $err = "Please select a gender.";
    } elseif ($dojDate < $dobDate) {
        $err = "Date of joining cannot be before date of birth.";
    } elseif ($dobDate > new DateTime()) {
        $err = "Date of birth cannot be in the future.";
    } elseif ($dojDate > new DateTime()) {
        $err = "Date of joining cannot be in the future.";
    } else {
        $ageAtJoining = $dojDate->diff($dobDate)->y;
        if ($ageAtJoining < 20) {
            $err = "Staff must be at least 20 years old at the time of joining.";
        } else {
            move_uploaded_file($_FILES["profile_pic"]["tmp_name"], "dist/img/" . $profile_pic);
            move_uploaded_file($_FILES["adharcard_img"]["tmp_name"], "dist/img/" . $adharcard_img);

            $query = "INSERT INTO iB_staff (name, staff_number, phone, email, password, sex, dob, doj, profile_pic, adharcard_img) VALUES (?,?,?,?,?,?,?,?,?,?)";
            $stmt = $mysqli->prepare($query);
            $rc = $stmt->bind_param('ssssssssss', $name, $staff_number, $phone, $email, $password, $sex, $dob, $doj, $profile_pic, $adharcard_img);
            $stmt->execute();

            if ($stmt) {
                $success = "Staff Account Created";
            } else {
                $err = "Please Try Again Or Try Later";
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
        <?php include("dist/_partials/nav.php"); ?>
        <?php include("dist/_partials/sidebar.php"); ?>

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Create Staff Account</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="pages_dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="pages_add_staff.php">iBanking Staff</a></li>
                                <li class="breadcrumb-item active">Add</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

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
                                        <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label for="staffNameInput">Staff Name</label>
                                                <input 
                                                    type="text" 
                                                    name="name" 
                                                    required 
                                                    class="form-control" 
                                                    id="staffNameInput"
                                                    pattern="[A-Za-z ]{2,}"
                                                    title="Staff name must contain only letters and spaces, at least 2 characters."
                                                    placeholder="Enter Staff Name"
                                                >
                                            </div>

                                            <div class="col-md-6 form-group">
                                                <label>Staff Number</label>
                                                <?php
                                                $length = 4;
                                                $_staffNumber = substr(str_shuffle('0123456789'), 1, $length);
                                                ?>
                                                <input type="text" readonly name="staff_number" value="iBank-STAFF-<?php echo $_staffNumber; ?>" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class=" col-md-6 form-group">
                                                <label>Staff Phone Number</label>
                                                <input 
                                                    type="text" 
                                                    name="phone" 
                                                    id="phone" 
                                                    required 
                                                    class="form-control" 
                                                    placeholder="Enter Staff phone number">
                                                <small id="phoneError" style="color:red;display:none;">Phone must be 10 digits</small>
                                            </div>

                                            <div class=" col-md-6 form-group">
                                                <label>Staff Gender</label>
                                                <select class="form-control" name="sex" required>
                                                    <option value="">Select Gender</option>
                                                    <option>Female</option>
                                                    <option>Male</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label>Staff Email</label>
                                                <input 
                                                    type="email" 
                                                    name="email" 
                                                    id="email" 
                                                    required 
                                                    class="form-control" 
                                                    placeholder="Enter email address">
                                                <small id="emailError" style="color:red;display:none;">Enter a valid email address</small>
                                            </div>

                                            <!-- 🔥 PASSWORD FIELD WITH TOGGLE -->
                                            <div class="col-md-6 form-group">
                                                <label>Staff Password</label>
                                                <div class="input-group">
                                                    <input 
                                                        type="password" 
                                                        name="password" 
                                                        id="password" 
                                                        required 
                                                        class="form-control" 
                                                        placeholder="Enter Staff Password">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text" id="togglePassword" style="cursor:pointer;">
                                                            <i class="fas fa-eye"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <small id="passwordError" style="color:red;display:none;">Password must be at least 6 characters</small>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class=" col-md-6 form-group">
                                                <label>Date of Birth</label>
                                                <input type="date" name="dob" required class="form-control">
                                            </div>
                                            <div class=" col-md-6 form-group">
                                                <label>Date of Joining</label>
                                                <input type="date" name="doj" required class="form-control">
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Staff Profile Picture</label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input 
                                                        type="file" 
                                                        name="profile_pic" 
                                                        class="custom-file-input" 
                                                        accept=".jpg, .jpeg, .png"
                                                        required
                                                    >
                                                    <label class="custom-file-label">Choose file</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label>Aadhaar Card Image</label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input 
                                                        type="file" 
                                                        name="adharcard_img" 
                                                        class="custom-file-input" 
                                                        accept=".jpg, .jpeg, .png"
                                                        required
                                                    >
                                                    <label class="custom-file-label">Choose file</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-footer">
                                        <button type="submit" name="create_staff_account" class="btn btn-success">Add Staff</button>
                                    </div>
                                </form>
                            </div>
                        </div>
            </section>
        </div>

        <?php include("dist/_partials/footer.php"); ?>
        <aside class="control-sidebar control-sidebar-dark"></aside>
    </div>

    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
    <script src="dist/js/demo.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            bsCustomFileInput.init();

            // 🔥 LIVE VALIDATION SCRIPT
            $("#phone").on("input", function() {
                let phone = $(this).val();
                if (!/^\d{10}$/.test(phone)) {
                    $("#phoneError").show();
                } else {
                    $("#phoneError").hide();
                }
            });

            $("#email").on("input", function() {
                let email = $(this).val();
                let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!regex.test(email)) {
                    $("#emailError").show();
                } else {
                    $("#emailError").hide();
                }
            });

            $("#password").on("input", function() {
                let pass = $(this).val();
                if (pass.length < 6) {
                    $("#passwordError").show();
                } else {
                    $("#passwordError").hide();
                }
            });

            // 🔥 SHOW / HIDE PASSWORD TOGGLE
            $("#togglePassword").on("click", function() {
                let passField = $("#password");
                let type = passField.attr("type") === "password" ? "text" : "password";
                passField.attr("type", type);

                // toggle icon
                $(this).find("i").toggleClass("fa-eye fa-eye-slash");
            });
        });
    </script>
</body>
</html>
