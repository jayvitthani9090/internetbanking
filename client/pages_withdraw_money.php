<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$client_id = $_SESSION['client_id'];

if (isset($_POST['withdrawal'])) {
    $tr_code = $_POST['tr_code'];
    $account_id = $_GET['account_id'];
    $acc_name = $_POST['acc_name'];
    $account_number = $_GET['account_number'];
    $acc_type = $_POST['acc_type'];
    $tr_type  = $_POST['tr_type'];
    $tr_status = $_POST['tr_status'];
    $client_id  = $_GET['client_id'];
    $client_name  = $_POST['client_name'];
    $transaction_amt = $_POST['transaction_amt'];
    $client_phone = $_POST['client_phone'];

    /*
    * Withdraw check: account balance >= withdraw amount
    */
    $result = "SELECT SUM(CASE WHEN tr_type='Deposit' THEN transaction_amt ELSE -transaction_amt END) 
               FROM iB_Transactions WHERE account_id=?";
    $stmt = $mysqli->prepare($result);
    $stmt->bind_param('i', $account_id);
    $stmt->execute();
    $stmt->bind_result($amt);
    $stmt->fetch();
    $stmt->close();

    if ($transaction_amt > $amt) {
        $err = "You Do Not Have Sufficient Funds. Current Balance: Rs. $amt";
    } else {
        //Insert into transactions
        $query = "INSERT INTO iB_Transactions 
            (tr_code, account_id, acc_name, account_number, acc_type, tr_type, tr_status, client_id, client_name, transaction_amt, client_phone) 
            VALUES (?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $mysqli->prepare($query);
        $stmt->bind_param(
            'sssssssssss', 
            $tr_code, 
            $account_id, 
            $acc_name, 
            $account_number, 
            $acc_type, 
            $tr_type, 
            $tr_status, 
            $client_id, 
            $client_name, 
            $transaction_amt, 
            $client_phone
        );
        if ($stmt->execute()) {
            $success = "Funds Withdrawn Successfully";
        } else {
            $err = "Please Try Again Later";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="content-type" content="text/html;charset=utf-8" />
    <?php include("dist/_partials/head.php"); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
    <div class="wrapper">
        <?php include("dist/_partials/nav.php"); ?>
        <?php include("dist/_partials/sidebar.php"); ?>

        <?php
        $account_id = $_GET['account_id'];
        $ret = "SELECT * FROM iB_bankAccounts WHERE account_id = ? ";
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('i', $account_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_object()) {
        ?>
            <div class="content-wrapper">
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1>Withdraw Money</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="pages_dashboard.php">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="pages_transactions.php">Transactions</a></li>
                                    <li class="breadcrumb-item active"><?php echo $row->acc_name; ?></li>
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
                                            <?php if (isset($err)) { ?>
                                                <div class="alert alert-danger"><?php echo $err; ?></div>
                                            <?php } ?>
                                            <?php if (isset($success)) { ?>
                                                <div class="alert alert-success"><?php echo $success; ?></div>
                                            <?php } ?>

                                            <div class="row">
                                                <div class="col-md-4 form-group">
                                                    <label>Client Name</label>
                                                    <input type="text" readonly name="client_name" value="<?php echo $row->client_name; ?>" class="form-control">
                                                </div>
                                                <div class="col-md-8 form-group">
                                                    <label>Client Phone</label>
                                                    <input type="text" readonly name="client_phone" value="<?php echo $row->client_phone; ?>" class="form-control">
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4 form-group">
                                                    <label>Account Name</label>
                                                    <input type="text" readonly name="acc_name" value="<?php echo $row->acc_name; ?>" class="form-control">
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <label>Account Number</label>
                                                    <input type="text" readonly name="account_number" value="<?php echo $row->account_number; ?>" class="form-control">
                                                </div>
                                                <div class="col-md-4 form-group">
                                                    <label>Account Type</label>
                                                    <input type="text" readonly name="acc_type" value="<?php echo $row->acc_type; ?>" class="form-control">
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 form-group">
                                                    <label>Transaction Code</label>
                                                    <?php
                                                    $length = 20;
                                                    $_transcode = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'), 1, $length);
                                                    ?>
                                                    <input type="text" name="tr_code" readonly value="<?php echo $_transcode; ?>" class="form-control">
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <label>Withdraw Amount (Rs.)</label>
                                                    <input type="number" min="1" name="transaction_amt" required class="form-control" id="transaction_amt">
                                                </div>
                                            </div>

                                            <input type="hidden" name="tr_type" value="Withdrawal">
                                            <input type="hidden" name="tr_status" value="Success">
                                        </div>
                                        <div class="card-footer">
                                            <button type="submit" name="withdrawal" class="btn btn-success">Withdraw Funds</button>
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

    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
    <script>
        $(document).ready(function() {
            bsCustomFileInput.init();
        });
    </script>
</body>
</html>
