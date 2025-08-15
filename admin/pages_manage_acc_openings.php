<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

// Fire staff deletion logic
if (isset($_GET['deleteBankAcc'])) {
  $id = intval($_GET['deleteBankAcc']);
  $adn = "DELETE FROM iB_bankAccounts WHERE account_id = ?";
  $stmt = $mysqli->prepare($adn);
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $stmt->close();

  if ($stmt) {
    $info = "iBanking Account Closed";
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
              <h1>Manage iBanking Accounts</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="pages_dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="pages_manage_acc_openings.php">iBank Accounts</a></li>
                <li class="breadcrumb-item active">Manage Accounts</li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Select on any action options to manage your accounts</h3>
              </div>

              <!-- 🔹 NEW DROPDOWN FILTER -->
              <div class="card-body">
                <div class="mb-3">
                  <label for="accTypeFilter"><strong>Filter by Account Type:</strong></label>
                  <select id="accTypeFilter" class="form-control" style="width:200px; display:inline-block;">
                    <option value="">All</option>
                    <option value="Saving">Saving</option>
                    <option value="Current">Current</option>
                  </select>
                </div>
              <!-- 🔹 END NEW DROPDOWN FILTER -->

                <table id="example1" class="table table-hover table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Name</th>
                      <th>Acc Number</th>
                      <th>Rate</th>
                      <th>Acc Type</th>
                      <th>Acc Owner</th>
                      <th>Aadhar Card Number</th>
                      <th>Pan Card Number</th>
                      <th>adhar image</th>
                      <th>pancard image</th>
                      <th>Client Image</th>
                      <th>other image</th>
                      <th>Date Opened</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    // Fetch all iB_Accs with new fields
                    $ret = "SELECT * FROM iB_bankAccounts ORDER BY RAND()";
                    $stmt = $mysqli->prepare($ret);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    $cnt = 1;
                    while ($row = $res->fetch_object()) {
                      $dateOpened = $row->created_at;
                    ?>
                      <tr>
                        <td><?php echo $cnt; ?></td>
                        <td><?php echo $row->acc_name; ?></td>
                        <td><?php echo $row->account_number; ?></td>
                        <td><?php echo $row->acc_rates; ?>%</td>
                        <td><?php echo $row->acc_type; ?></td>
                        <td><?php echo $row->client_name; ?></td>
                        <td><?php echo $row->adhar_number; ?></td>
                        <td><?php echo $row->pancard_number; ?></td>
                        <td>
                          <?php if ($row->adhar_image) { ?>
                            <img src="<?php echo $row->adhar_image; ?>" alt="adhar Image" width="100" height="100">
                          <?php } else { ?>
                            No Image
                          <?php } ?>
                        </td>
                        <td>
                          <?php if ($row->pancard_image) { ?>
                            <img src="<?php echo $row->pancard_image; ?>" alt="pancard Image" width="50" height="50">
                          <?php } else { ?>
                            No Image
                          <?php } ?>
                        </td>
                        <td>
                          <?php if ($row->gallery_image) { ?>
                            <img src="<?php echo $row->gallery_image; ?>" alt="Client Image" width="50" height="50">
                          <?php } else { ?>
                            No Image
                          <?php } ?>
                        </td>
                        <td>
                          <?php if ($row->other_image) { ?>
                            <img src="<?php echo $row->other_image; ?>" alt="other Image" width="50" height="50">
                          <?php } else { ?>
                            No Image
                          <?php } ?>
                        </td>
                        <td><?php echo date("d-M-Y", strtotime($dateOpened)); ?></td>
                        <td>
                          <a class="btn col-md-13 btn-success btn-sm" href="pages_update_client_accounts.php?account_id=<?php echo $row->account_id; ?>">
                            <i class="fas fa-cogs"></i>
                            Manage
                          </a>
                          <a class="btn col-md-10 btn-danger btn-sm" href="pages_manage_acc_openings.php?deleteBankAcc=<?php echo $row->account_id; ?>">
                            <i class="fas fa-times"></i>
                            Close Account
                          </a>
                        </td>
                      </tr>
                    <?php $cnt = $cnt + 1; } ?>
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <?php include("dist/_partials/footer.php"); ?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark"></aside>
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

  <!-- 🔹 UPDATED SCRIPT WITH FILTER FUNCTIONALITY -->
  <script>
    $(function() {
      var table = $("#example1").DataTable();

      $('#accTypeFilter').on('change', function() {
        table.column(4) // Acc Type column index (0-based)
             .search(this.value)
             .draw();
      });
    });
  </script>
  <!-- 🔹 END UPDATED SCRIPT -->

</body>
</html>
