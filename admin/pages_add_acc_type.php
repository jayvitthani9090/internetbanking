<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

if (isset($_POST['create_acc_type'])) {
    // Register account type
    $name = $_POST['name'];
    $description = $_POST['description'];
    $rate = $_POST['rate'];
    $code = $_POST['code'];

    // Backend validation for Rate (only percentage allowed 0–100)
    if (!preg_match('/^(100(\.0{1,2})?|[0-9]{1,2}(\.[0-9]{1,2})?)$/', $rate)) {
        $err = "Please enter a valid percentage between 0 - 100.";
    } else {
        // Check if account category name already exists
        $check_query = "SELECT * FROM iB_Acc_types WHERE name = ?";
        $stmt_check = $mysqli->prepare($check_query);
        $stmt_check->bind_param('s', $name);
        $stmt_check->execute();
        $result = $stmt_check->get_result();

        if ($result->num_rows > 0) {
            // Category name already exists
            $err = "Account Category Name already exists. Please choose another name.";
        } else {
            // Insert Captured information to the database table
            $query = "INSERT INTO iB_Acc_types (name, description, rate, code) VALUES (?,?,?,?)";
            $stmt = $mysqli->prepare($query);
            $rc = $stmt->bind_param('ssss', $name, $description, $rate, $code);
            $stmt->execute();

            if ($stmt) {
                $success = "Account Category Created Successfully";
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
        <!-- Navbar -->
        <?php include("dist/_partials/nav.php"); ?>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <?php include("dist/_partials/sidebar.php"); ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Create Account Categories</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="pages_dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="pages_add_acc_type.php">iBanking</a></li>
                                <li class="breadcrumb-item active">Add</li>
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
                            <!-- general form elements -->
                            <div class="card card-purple">
                                <div class="card-header">
                                    <h3 class="card-title">Fill All Fields</h3>
                                </div>
                                <!-- form start -->
                                <form method="post" enctype="multipart/form-data" role="form">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class=" col-md-4 form-group">
                                                <label>Account Category Name</label>
                                                <input type="text" name="name" required class="form-control">
                                            </div>
                                            <div class=" col-md-4 form-group">
                                                <label>Account Category Rates % Per Year</label>
                                                <input type="text" name="rate" required class="form-control" 
                                                       inputmode="decimal"
                                                       pattern="^(100(\.0{1,2})?|[0-9]{1,2}(\.[0-9]{1,2})?)$"
                                                       title="Enter percentage between 0 - 100 (e.g., 5, 7.5, 99.99)">
                                            </div>
                                            <div class=" col-md-4 form-group">
                                                <label>Account Category Code</label>
                                                <?php
                                                $length = 5;
                                                $_Number = substr(str_shuffle('0123456789QWERTYUIOPLKJHGFDSAZXCVBNM'), 1, $length);
                                                ?>
                                                <input type="text" readonly name="code" value="ACC-CAT-<?php echo $_Number; ?>" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class=" col-md-12 form-group">
                                                <label>Account Category Description</label>
                                                <textarea name="description" required class="form-control" id="desc"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.card-body -->
                                    <div class="card-footer">
                                        <button type="submit" name="create_acc_type" class="btn btn-success">Add Account Type</button>
                                    </div>
                                </form>
                            </div>
                        </div>
            </section>
        </div>
        <?php include("dist/_partials/footer.php"); ?>
    </div>

    <!-- jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
    <script src="dist/js/demo.js"></script>
    <script>
        $(document).ready(function() {
            bsCustomFileInput.init();
        });

        // Real-time check for percentage input
        document.querySelector("input[name='rate']").addEventListener("input", function(e) {
            this.value = this.value.replace(/[^0-9.]/g, ''); // remove everything except numbers & dot
            if (parseFloat(this.value) > 100) {
                this.value = "100";
            }
        });
    </script>

    <!--Load CK EDITOR Javascript-->
    <script src="//cdn.ckeditor.com/4.6.2/basic/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('desc');
    </script>
</body>
</html>
