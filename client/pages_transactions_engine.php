<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$client_id = $_SESSION['client_id'];

// Rollback transaction
if (isset($_GET['RollBack_Transaction'])) {
    $id = intval($_GET['RollBack_Transaction']);
    $adn = "DELETE FROM iB_Transactions WHERE tr_id = ?";
    $stmt = $mysqli->prepare($adn);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    if ($stmt) {
        $info = "Transaction Rolled Back Successfully!";
    } else {
        $err = "Try Again Later";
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

    <!-- Content Wrapper -->
    <div class="content-wrapper">

        <!-- Content Header -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Transaction History</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="pages_dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Transactions</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- Filters Section -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Filter Transactions</h3>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="">
                                <div class="form-row">
                                    <!-- Year -->
                                    <div class="col-md-2">
                                        <label for="year">Year</label>
                                        <select class="form-control" name="year">
                                            <option value="">Select Year</option>
                                            <?php
                                            $currentYear = date("Y");
                                            for ($year = 2000; $year <= $currentYear; $year++) {
                                                echo '<option value="'.$year.'" '.(isset($_GET['year']) && $_GET['year']==$year ? 'selected' : '').'>'.$year.'</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <!-- Month -->
                                    <div class="col-md-2">
                                        <label for="month">Month</label>
                                        <select class="form-control" name="month">
                                            <option value="">Select Month</option>
                                            <?php
                                            $months = [
                                                '01' => 'January', '02' => 'February', '03' => 'March',
                                                '04' => 'April', '05' => 'May', '06' => 'June',
                                                '07' => 'July', '08' => 'August', '09' => 'September',
                                                '10' => 'October', '11' => 'November', '12' => 'December'
                                            ];
                                            foreach ($months as $key=>$value){
                                                echo '<option value="'.$key.'" '.(isset($_GET['month']) && $_GET['month']==$key ? 'selected' : '').'>'.$value.'</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <!-- Week -->
                                    <div class="col-md-2">
                                        <label for="week">Week</label>
                                        <select class="form-control" name="week">
                                            <option value="">Select Week</option>
                                            <?php
                                            for($week=1; $week<=52; $week++){
                                                echo '<option value="'.$week.'" '.(isset($_GET['week']) && $_GET['week']==$week ? 'selected' : '').'>Week '.$week.'</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <!-- Day -->
                                    <div class="col-md-2">
                                        <label for="day">Day</label>
                                        <select class="form-control" name="day">
                                            <option value="">Select Day</option>
                                            <?php
                                            for($day=1; $day<=31; $day++){
                                                $d = str_pad($day, 2, '0', STR_PAD_LEFT);
                                                echo '<option value="'.$d.'" '.(isset($_GET['day']) && $_GET['day']==$d ? 'selected' : '').'>'.$d.'</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <!-- Submit -->
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary mt-4">Search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Transaction Table -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Transaction List</h3>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Transaction Code</th>
                                        <th>Account No.</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Acc. Owner</th>
                                        <th>Timestamp</th>
                                        <!-- <th>Action</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Get filter parameters
                                    $year = isset($_GET['year']) ? $_GET['year'] : '';
                                    $month = isset($_GET['month']) ? $_GET['month'] : '';
                                    $week = isset($_GET['week']) ? $_GET['week'] : '';
                                    $day = isset($_GET['day']) ? $_GET['day'] : '';

                                    // Base query
                                    $query = "SELECT * FROM iB_Transactions WHERE client_id = ?";
                                    $types = 'i';
                                    $params = [$client_id];

                                    if($year){ $query .= " AND YEAR(created_at) = ?"; $types.='i'; $params[]=$year;}
                                    if($month){ $query .= " AND MONTH(created_at) = ?"; $types.='i'; $params[]=$month;}
                                    if($week){ $query .= " AND WEEK(created_at) = ?"; $types.='i'; $params[]=$week;}
                                    if($day){ $query .= " AND DAY(created_at) = ?"; $types.='i'; $params[]=$day;}

                                    $query .= " ORDER BY created_at DESC";

                                    $stmt = $mysqli->prepare($query);
                                    $stmt->bind_param($types, ...$params);
                                    $stmt->execute();
                                    $res = $stmt->get_result();

                                    $cnt=1;
                                    while($row = $res->fetch_object()){
                                        $transTstamp = $row->created_at;
                                        $alertClass = $row->tr_type == 'Deposit' ? 
                                            "<span class='badge badge-success'>$row->tr_type</span>" :
                                            ($row->tr_type == 'Withdrawal' ? 
                                                "<span class='badge badge-danger'>$row->tr_type</span>" :
                                                "<span class='badge badge-warning'>$row->tr_type</span>");
                                    ?>
                                    <tr>
                                        <td><?php echo $cnt; ?></td>
                                        <td><?php echo $row->tr_code; ?></td>
                                        <td><?php echo $row->account_number; ?></td>
                                        <td><?php echo $alertClass; ?></td>
                                        <td>Rs. <?php echo $row->transaction_amt; ?></td>
                                        <td><?php echo $row->client_name; ?></td>
                                        <td><?php echo date("d-M-Y h:i:s", strtotime($transTstamp)); ?></td>
                                        <!-- <td>
                                            <a href="?RollBack_Transaction=<?php echo $row->tr_id;?>" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Are you sure you want to rollback this transaction?');">
                                               Rollback
                                            </a>
                                        </td> -->
                                    </tr>
                                    <?php $cnt++; } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
    <!-- /.content-wrapper -->
    <?php include("dist/_partials/footer.php"); ?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark"></aside>

</div>
<!-- ./wrapper -->

<!-- jQuery & Bootstrap & DataTables -->
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script src="dist/js/demo.js"></script>

<script>
$(function () {
    $("#example1").DataTable();
});
</script>

</body>
</html>
