<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

if (isset($_POST['update_acc_type'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $rate = trim($_POST['rate']); 
    $code = $_GET['code'];

    // Rate validate (allow only number with optional % sign)
    if (!preg_match("/^(100(\.0{1,2})?|[0-9]{1,2}(\.[0-9]{1,2})?)%?$/", $rate)) {
        $err = "Invalid Rate! Please enter a valid percentage (0 - 100).";
    } else {
        // Remove % if user entered
        $rate = rtrim($rate, "%");

        $query = "UPDATE iB_Acc_types SET name=?, description=?, rate=? WHERE code=? ";
        $stmt = $mysqli->prepare($query);
        $rc = $stmt->bind_param('ssss', $name, $description, $rate, $code);
        $stmt->execute();

        if ($stmt) {
            $success = "iBank Account Category Updated";
        } else {
            $err = "Please Try Again Or Try Later";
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

        <?php
        $code = $_GET['code'];
        $ret = "SELECT * FROM iB_Acc_types WHERE code = ? ";
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('s', $code);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_object()) {
        ?>
            <div class="content-wrapper">
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1>Update <?php echo $row->name; ?></h1>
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
                                    <form method="post" enctype="multipart/form-data" role="form" onsubmit="return validateRate();">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class=" col-md-4 form-group">
                                                    <label>Account Category Name</label>
                                                    <input type="text" name="name" value="<?php echo $row->name; ?>" readonly class="form-control">
                                                </div>
                                                <div class=" col-md-4 form-group">
                                                    <label>Account Category Rates % Per Year</label>
                                                    <input type="text" name="rate" value="<?php echo $row->rate; ?>%" 
                                                           required class="form-control" id="rateInput"
                                                           inputmode="decimal" pattern="^(100(\.0{1,2})?|[0-9]{1,2}(\.[0-9]{1,2})?)%?$"
                                                           title="Enter valid percentage (0 - 100)">
                                                </div>
                                                <div class=" col-md-4 form-group">
                                                    <label>Account Category Code</label>
                                                    <input type="text" readonly name="code" value="<?php echo $row->code; ?>" class="form-control">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class=" col-md-12 form-group">
                                                    <label>Account Category Description</label>
                                                    <textarea name="description" required class="form-control" id="desc"><?php echo $row->description; ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <button type="submit" name="update_acc_type" class="btn btn-success">Update Account</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                </section>
            </div>
        <?php } ?>
        <?php include("dist/_partials/footer.php"); ?>
    </div>

    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
    <script src="dist/js/demo.js"></script>
    <script>
        $(document).ready(function() { bsCustomFileInput.init(); });

        function validateRate() {
            let rate = document.getElementById("rateInput").value.trim();
            let regex = /^(100(\.0{1,2})?|[0-9]{1,2}(\.[0-9]{1,2})?)%?$/;
            if (!regex.test(rate)) {
                alert("❌ Please enter a valid percentage (0 - 100). Example: 5, 7.5, 10%");
                return false;
            }
            return true;
        }
    </script>
    <script src="//cdn.ckeditor.com/4.6.2/basic/ckeditor.js"></script>
    <script> CKEDITOR.replace('desc'); </script>
</body>
</html>
