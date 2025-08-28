<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$client_id = $_SESSION['client_id'];
//roll back transaction
if (isset($_GET['RollBack_Transaction'])) {
  $id = intval($_GET['RollBack_Transaction']);
  $adn = "DELETE FROM  iB_Transactions  WHERE tr_id = ?";
  $stmt = $mysqli->prepare($adn);
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $stmt->close();

  if ($stmt) {
    $info = "Transaction Rolled Back";
  } else {
    $err = "Try Again Later";
  }
}

?>
<!-- Log on to codeastro.com for more projects! -->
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
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1>Transaction History</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="pages_dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="pages_transactions_engine.php">Transaction History</a></li>
                <li class="breadcrumb-item active">Transactions</li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>
      <section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Select on any action options to manage Transactions</h3>
                    <!-- Search Form -->
                    <form method="GET" action="">
    <div class="form-row">
        <div class="col-md-2">
            <label for="year">Year</label>
            <select class="form-control" name="year">
                <option value="">Select Year</option>
                <?php
                // Example range of years (you can adjust this as needed)
                $currentYear = date("Y");
                for ($year = 2000; $year <= $currentYear; $year++) {
                    echo '<option value="' . $year . '" ' . (isset($_GET['year']) && $_GET['year'] == $year ? 'selected' : '') . '>' . $year . '</option>';
                }
                ?>
            </select>
        </div>

        <div class="col-md-2">
            <label for="month">Month</label>
            <select class="form-control" name="month">
                <option value="">Select Month</option>
                <?php
                // List of months
                $months = [
                    '01' => 'January', '02' => 'February', '03' => 'March',
                    '04' => 'April', '05' => 'May', '06' => 'June',
                    '07' => 'July', '08' => 'August', '09' => 'September',
                    '10' => 'October', '11' => 'November', '12' => 'December'
                ];
                foreach ($months as $key => $value) {
                    echo '<option value="' . $key . '" ' . (isset($_GET['month']) && $_GET['month'] == $key ? 'selected' : '') . '>' . $value . '</option>';
                }
                ?>
            </select>
        </div>

        <div class="col-md-2">
            <label for="week">Week</label>
            <select class="form-control" name="week">
                <option value="">Select Week</option>
                <?php
                // Example: 1-52 weeks in a year
                for ($week = 1; $week <= 52; $week++) {
                    echo '<option value="' . $week . '" ' . (isset($_GET['week']) && $_GET['week'] == $week ? 'selected' : '') . '>Week ' . $week . '</option>';
                }
                ?>
            </select>
        </div>

        <div class="col-md-2">
            <label for="day">Day</label>
            <select class="form-control" name="day">
                <option value="">Select Day</option>
                <?php
                // Example: Days 1-31
                for ($day = 1; $day <= 31; $day++) {
                    echo '<option value="' . str_pad($day, 2, '0', STR_PAD_LEFT) . '" ' . (isset($_GET['day']) && $_GET['day'] == str_pad($day, 2, '0', STR_PAD_LEFT) ? 'selected' : '') . '>' . str_pad($day, 2, '0', STR_PAD_LEFT) . '</option>';
                }
                ?>
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary mt-4">Search</button>
        </div>
    </div>
</form>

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

                            // Initialize the parameter types and values
                            $types = 'i';
                            $params = [$client_id];

                            // Apply filters if present
                            if ($year) {
                                $query .= " AND YEAR(created_at) = ?";
                                $types .= 'i';
                                $params[] = $year;
                            }

                            if ($month) {
                                $query .= " AND MONTH(created_at) = ?";
                                $types .= 'i';
                                $params[] = $month;
                            }

                            if ($week) {
                                $query .= " AND WEEK(created_at) = ?";
                                $types .= 'i';
                                $params[] = $week;
                            }

                            if ($day) {
                                $query .= " AND DAY(created_at) = ?";
                                $types .= 'i';
                                $params[] = $day;
                            }

                            // Order by the most recent transaction
                            $query .= " ORDER BY created_at DESC";

                            // Prepare the query
                            $stmt = $mysqli->prepare($query);

                            // Bind the parameters dynamically
                            $stmt->bind_param($types, ...$params);

                            // Execute the query
                            $stmt->execute();
                            $res = $stmt->get_result();

                            // Display results
                            $cnt = 1;
                            if ($res->num_rows > 0) {
                                while ($row = $res->fetch_object()) {
                                    $transTstamp = $row->created_at;
                                    // Determine the transaction type badge
                                    if ($row->tr_type == 'Deposit') {
                                        $alertClass = "<span class='badge badge-success'>$row->tr_type</span>";
                                    } elseif ($row->tr_type == 'Withdrawal') {
                                        $alertClass = "<span class='badge badge-danger'>$row->tr_type</span>";
                                    } else {
                                        $alertClass = "<span class='badge badge-warning'>$row->tr_type</span>";
                                    }
                                    ?>
                                    <tr>
                                        <td><?php echo $cnt; ?></td>
                                        <td><?php echo $row->tr_code; ?></td>
                                        <td><?php echo $row->account_number; ?></td>
                                        <td><?php echo $alertClass; ?></td>
                                        <td>Rs. <?php echo $row->transaction_amt; ?></td>
                                        <td><?php echo $row->client_name; ?></td>
                                        <td><?php echo date("d-M-Y h:m:s", strtotime($transTstamp)); ?></td>
                                    </tr>
                                    <?php
                                    $cnt++;
                                }
                            } else {
                                echo "<tr><td colspan='7'>No transactions available for the selected filters.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Select on any action options to manage Transactions</h3>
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
                  <tbody><!-- Log on to codeastro.com for more projects! -->
                    <?php
                    //Get latest transactions 
                    $client_id = $_SESSION['client_id'];
                    $ret = "SELECT * FROM `iB_Transactions` WHERE client_id =? ORDER BY `iB_Transactions`.`created_at` DESC ";
                    $stmt = $mysqli->prepare($ret);
                    $stmt->bind_param('i', $client_id);
                    $stmt->execute(); //ok
                    $res = $stmt->get_result();
                    $cnt = 1;
                    while ($row = $res->fetch_object()) {
                      /* Trim Transaction Timestamp to 
                            *  User Uderstandable Formart  DD-MM-YYYY :
                            */
                      $transTstamp = $row->created_at;
                      //Perfom some lil magic here
                      if ($row->tr_type == 'Deposit') {
                        $alertClass = "<span class='badge badge-success'>$row->tr_type</span>";
                      } elseif ($row->tr_type == 'Withdrawal') {
                        $alertClass = "<span class='badge badge-danger'>$row->tr_type</span>";
                      } else {
                        $alertClass = "<span class='badge badge-warning'>$row->tr_type</span>";
                      }
                    ?>

                      <tr>
                        <td><?php echo $cnt; ?></td>
                        <td><?php echo $row->tr_code; ?></a></td>
                        <td><?php echo $row->account_number; ?></td>
                        <td><?php echo $alertClass; ?></td>
                        <td>Rs. <?php echo $row->transaction_amt; ?></td>
                        <td><?php echo $row->client_name; ?></td>
                        <td><?php echo date("d-M-Y h:m:s ", strtotime($transTstamp)); ?></td>
                         
<!-- <td>
                          <a class="badge badge-danger" href="pages_transactions_engine.php?RollBack_Transaction=<?php echo $row->tr_id; ?>">
                            <i class="fas fa-power-off"></i>
                            Roll Back Transaction
                          </a>

                        </td> -->
                      </tr>
                    <?php $cnt = $cnt + 1;
                    } ?>
                    </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div><!-- Log on to codeastro.com for more projects! -->
        <!-- /.row -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <?php include("dist/_partials/footer.php"); ?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
      <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
  </div>
  <!-- ./wrapper -->

  <!-- jQuery -->
  <script src="plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- DataTables -->
  <script src="plugins/datatables/jquery.dataTables.js"></script>
  <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
  <!-- AdminLTE App -->
  <script src="dist/js/adminlte.min.js"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="dist/js/demo.js"></script>
  <!-- page script -->
  <script>
    $(function() {
      $("#example1").DataTable();
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
      });
    });
  </script>
</body>

</html>
























