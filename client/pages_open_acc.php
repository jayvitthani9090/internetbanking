<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$client_id = $_SESSION['client_id'];
//register new account
if (isset($_POST['open_account'])) {
    // Retrieve input data
    $acc_name = $_POST['acc_name'];
    $account_number = $_POST['account_number'];
    $acc_type = $_POST['acc_type'];
    $acc_rates = $_POST['acc_rates'];
    $acc_status = $_POST['acc_status'];
    $acc_amount = $_POST['acc_amount'];
    $client_id  = $_SESSION['client_id'];
    $client_name = $_POST['client_name'];
    $client_phone = $_POST['client_phone'];
    $client_number = $_POST['client_number'];
    $client_email  = $_POST['client_email'];
    $client_adr  = $_POST['client_adr'];
    $adhar_number = $_POST['adhar_number'];  
    $pancard_number = $_POST['pancard_number'];
    $adhar_image=$_FILES['adhar_image'];
    $pancard_image=$_FILES['pancard_image'];
    $gallery_image=$_FILES['gallery_image'];
    $other_image=$_FILES['other_image'];

       // Assuming you have uploaded the files and stored them in variables, get the file paths/names
if (isset($_FILES['adhar_image']) && $_FILES['adhar_image']['error'] == 0) {
    $adhar_image = "../uploads/" . basename($_FILES['adhar_image']['name']);
    move_uploaded_file($_FILES['adhar_image']['tmp_name'], $adhar_image);
} else {
    $adhar_image = null; // Handle case where no file is uploaded
}

if (isset($_FILES['pancard_image']) && $_FILES['pancard_image']['error'] == 0) {
    $pancard_image = "../uploads/" . basename($_FILES['pancard_image']['name']);
    move_uploaded_file($_FILES['pancard_image']['tmp_name'], $pancard_image);
} else {
    $pancard_image = null;
}

if (isset($_FILES['gallery_image']) && $_FILES['gallery_image']['error'] == 0) {
    $gallery_image = "../uploads/" . basename($_FILES['gallery_image']['name']);
    move_uploaded_file($_FILES['gallery_image']['tmp_name'], $gallery_image);
} else {
    $gallery_image = null;
}

if (isset($_FILES['other_image']) && $_FILES['other_image']['error'] == 0) {
    $other_image = "../uploads/" . basename($_FILES['other_image']['name']);
    move_uploaded_file($_FILES['other_image']['tmp_name'], $other_image);
} else {
    $other_image = null;
}




    // Check if Aadhaar or PAN card numbers already exist in the database
    $check_query = "SELECT * FROM iB_bankaccounts WHERE adhar_number = ? OR pancard_number = ?";
    
    // Prepare the query
    $stmt_check = $mysqli->prepare($check_query);
    if ($stmt_check === false) {
        // If preparation fails, show the error
        die('Error preparing the query: ' . $mysqli->error);
    }

    // Bind parameters
    $stmt_check->bind_param('ss', $adhar_number, $pancard_number);
    
    // Execute the query
    $stmt_check->execute();
    $res_check = $stmt_check->get_result();
    
    if ($res_check->num_rows > 0) {
        // Aadhaar or PAN card number already exists
        $err = "Aadhaar or PAN card number already exists. Please try with a different number.";
    } else {
        // Proceed with file upload and insert data into the database if no duplicates found

        // Process image upload and insert logic here...

        // Insert query
        $query = "INSERT INTO iB_bankAccounts (acc_name, account_number, acc_type, acc_rates, acc_status, acc_amount, client_id, client_name, client_phone, client_number, client_email, client_adr, adhar_number, pancard_number, adhar_image, pancard_image, gallery_image, other_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
        
        // Prepare the query
        $stmt = $mysqli->prepare($query);
        if ($stmt === false) {
            // If preparation fails, show the error
            echo "Error preparing query: " . $mysqli->error;
            exit;
        }

        // Bind parameters (adjust according to the actual fields)
        $stmt->bind_param('ssssssssssssssssss', $acc_name, $account_number, $acc_type, $acc_rates, $acc_status, $acc_amount, $client_id, $client_name, $client_phone, $client_number, $client_email, $client_adr, $adhar_number, $pancard_number, $adhar_image, $pancard_image, $gallery_image, $other_image);

        // Execute the query
        if ($stmt->execute()) {
            $success = "iBank Account Opened Successfully!";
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
        <!-- Navbar -->
        <?php include("dist/_partials/nav.php"); ?>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <?php include("dist/_partials/sidebar.php"); ?>

        <!-- Content Wrapper. Contains page content -->
        <?php
        $client_id = $_SESSION['client_id'];
        $ret = "SELECT * FROM  iB_clients WHERE client_id = ? ";
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('i', $client_id);
        $stmt->execute(); //ok
        $res = $stmt->get_result();
        $cnt = 1;
        while ($row = $res->fetch_object()) {

        ?>
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h1>Open <?php echo $row->name; ?> iBanking Account</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="pages_dashboard.php">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="pages_open_acc.php">iBanking Accounts</a></li>
                                    <li class="breadcrumb-item"><a href="pages_open_acc.php">Open </a></li>
                                    <li class="breadcrumb-item active"><?php echo $row->name; ?></li>
                                </ol>
                            </div>
                        </div>
                    </div><!-- /.container-fluid -->
                </section>

                <!-- Main content -->
                <section class="content">
                    <div class="container-fluid">
                        <div class="row">
                            <!-- left column -->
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
                                                <div class=" col-md-6 form-group">
                                                    <label for="exampleInputEmail1">Client Name</label>
                                                    <input type="text" readonly name="client_name" value="<?php echo $row->name; ?>" required class="form-control" id="exampleInputEmail1">
                                                </div>
                                                <div class=" col-md-6 form-group">
                                                    <label for="exampleInputPassword1">Client Number</label>
                                                    <input type="text" readonly name="client_number" value="<?php echo $row->client_number; ?>" class="form-control" id="exampleInputPassword1">
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class=" col-md-12 form-group">
                                                    <label for="exampleInputEmail1">Client Phone Number</label>
                                                    <input type="text" readonly name="client_phone" value="<?php echo $row->phone; ?>" required class="form-control" id="exampleInputEmail1">
                                                </div>
                                               
                                            </div>

                                            <div class="row">
                                                <div class=" col-md-6 form-group">
                                                    <label for="exampleInputEmail1">Client Email</label>
                                                    <input type="email" readonly name="client_email" value="<?php echo $row->email; ?>" required class="form-control" id="exampleInputEmail1">
                                                </div>
                                                <div class=" col-md-6 form-group">
                                                    <label for="exampleInputEmail1">Client Address</label>
                                                    <input type="text" name="client_adr" readonly value="<?php echo $row->address; ?>" required class="form-control" id="exampleInputEmail1">
                                                </div>
                                            </div>
                                            <!-- ./End Personal Details -->

                                            <!--Bank Account Details-->
                                            <div class="row">
                                                <div class=" col-md-6 form-group">
                                                    <label for="exampleInputEmail1">iBank Account Type</label require>
                                                      <select class="form-control" onChange="getiBankAccs(this.value);" name="acc_type" >
                                                         <option>Select Any iBank Account types</option>  
                                                        <?php
                                                        //fetch all iB_Acc_types
                                                        $ret = "SELECT * FROM  iB_Acc_types ORDER BY RAND() ";
                                                        $stmt = $mysqli->prepare($ret);
                                                        $stmt->execute(); //ok
                                                        $res = $stmt->get_result();
                                                        $cnt = 1;
                                                        while ($row = $res->fetch_object()) {

                                                        ?>
                                                            <option value="<?php echo $row->name; ?> "> <?php echo $row->name; ?> </option>
                                                        <?php } ?>
                                                    </select>

                                                </div>
                                                <div class=" col-md-6 form-group">
                                                    <label for="exampleInputEmail1">Account Type Rates (%)</label>
                                                    <input type="text" name="acc_rates" readonly required class="form-control" id="AccountRates" >
                                                </div>

                                                <div class=" col-md-6 form-group" style="display:none">
                                                    <label for="exampleInputEmail1">Account Status</label>
                                                    <input type="text" name="acc_status" value="Active" readonly required class="form-control">
                                                </div>

                                                <div class=" col-md-6 form-group" style="display:none">
                                                    <label for="exampleInputEmail1">Account Amount</label>
                                                    <input type="text" name="acc_amount" value="0" readonly required class="form-control">
                                                </div>

                                            </div>
                                            <div class="row">
                                            <div class="col-md-6 form-group">
                                           <label for="accountHolderName">Account Holder Name</label>
                              <input type="text" name="acc_name" required class="form-control" id="accountHolderName" 
        oninput="validateName()" placeholder="Enter Account Holder's Name">
</div>


<script type="text/javascript">
    // Function to validate that only letters (no numbers) are entered
    function validateName() {
        var nameInput = document.getElementById("accountHolderName");
        var nameValue = nameInput.value;

        // Regular expression to allow only alphabets and spaces (no numbers or special characters)
        var regex = /^[A-Za-z\s]+$/;

        // Check if the input value matches the regular expression
        if (!regex.test(nameValue)) {
            nameInput.setCustomValidity("Only Character and spaces are allowed in the Account Holder's Name.");
        } else {
            nameInput.setCustomValidity(""); // Clear validation message if input is valid
        }
    }
</script>




                                                <div class=" col-md-6 form-group">
                                                    <label for="exampleInputEmail1">Account Number</label>
                                                    <?php
                                                    //PHP function to generate random account number
                                                    $length = 12;
                                                    $_accnumber =  substr(str_shuffle('0123456789'), 1, $length);
                                                    ?>
                                                    <input type="text" readonly name="account_number" value="<?php echo $_accnumber; ?>" required class="form-control" id="exampleInputEmail1">
                                                </div>

                                                <!-- Aadhar Card Input Field -->
                                                <div class="col-md-6 form-group">
    <label for="adhar_number">Aadhaar Card Number</label>
    <input type="text" name="adhar_number" id="adhar_number" required class="form-control" 
           maxlength="12" pattern="\d{12}" oninput="validateAadharCard()" 
           title="Aadhaar Card number must be a 12-digit number" placeholder="Enter 12-digit Aadhaar Number">
    <div id="adhar_error" style="display: none; color: red;">Please enter a valid 12-digit Aadhaar number.</div>

</div>


<div class="col-md-6 form-group">
    <label for="pancard_number">Pan Card Number</label>
    <input type="text" name="pancard_number" id="pancard_number" required class="form-control" 
        maxlength="10" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" title="Pan Card Number must be in the format: AAAAA1234A"
        placeholder="Enter Pan Card Number">
</div>

<div class="col-md-6 form-group">
    <label for="adhar_image">Aadhaar Card Image</label>
    <input type="file" name="adhar_image" class="form-control" id="adhar_image" accept="image/jpeg, image/png, image/jpg" onchange="validateAadharImage(event)" required>
    <div id="adhar_error" style="display: none; color: red;">Please upload a valid Aadhaar card image (JPEG, PNG).</div>
    <div id="adhar_api_error" style="display: none; color: red;">The image does not appear to be a valid Aadhaar card image. Please check the file.</div>
</div>

<!-- <script type="text/javascript">
    // Function to validate that only Aadhaar image (JPEG/PNG) is uploaded
    function validateAadharImage(event) {
        var fileInput = event.target;
        var file = fileInput.files[0];

        // Check if a file is selected
        if (file) {
            var fileType = file.type;
            var validTypes = ['image/jpeg', 'image/png']; // Accept only jpeg and png images

            // Check if the file type matches the accepted types
            if (!validTypes.includes(fileType)) {
                document.getElementById('adhar_error').style.display = 'block';
                fileInput.value = ''; // Reset the file input if the file type is invalid
                document.getElementById('adhar_api_error').style.display = 'none'; // Hide API error
            } else {
                document.getElementById('adhar_error').style.display = 'none';
                // Call the API to verify if the image is a valid Aadhaar card
                verifyAadharImage(file);
            }
        }
    }

    // Function to verify the Aadhaar image using an API call (Server-side)
    function verifyAadharImage(file) {
        var formData = new FormData();
        formData.append('adhar_image', file);

        // Make an API call to verify the Aadhaar card image
        fetch('YOUR_API_ENDPOINT_HERE', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Image is valid
                document.getElementById('adhar_api_error').style.display = 'none';
            } else {
                // Image is not valid Aadhaar card image
                document.getElementById('adhar_api_error').style.display = 'block';
            }
        })
        .catch(error => {
            // Handle any errors during the API call
            console.error('Error verifying Aadhaar image:', error);
            document.getElementById('adhar_api_error').style.display = 'block';
        });
    }
</script> -->


    

    <!-- <div class="col-md-6 form-g roup">
        <label for="pancard_image">pan card image</label>
        <input type="file" name="pancard_image" class="form-control" id="pancard_image" accept="image/*" onchange="previewImage(event)" required>
    </div> -->
    <div class="col-md-6 form-group">
    <label for="pancard_image">Pan Card Image</label>
    <input type="file" name="pancard_image" class="form-control" id="pancard_image" accept=".jpg, .jpeg, .png" onchange="previewImage(event)" required>
</div>
<!-- 
<script>
    function previewImage(event) {
        var file = event.target.files[0]; // Get the selected file
        var reader = new FileReader(); // Create a FileReader object
        
        // Check if the file is either .jpg, .jpeg, or .png
        var validExtensions = ['image/jpeg', 'image/png'];
        if (validExtensions.includes(file.type)) {
            reader.onload = function(e) {
                var preview = document.getElementById('preview');
                preview.src = e.target.result; // Set the image source to the file content
                preview.style.display = 'block'; // Display the image preview
            };

            if (file) {
                reader.readAsDataURL(file); // Read the file as a Data URL
            }
        } else {
            alert("Please upload a .jpg or .png file.");
            event.target.value = ''; // Reset the file input
        }
    }
</script> -->


    <div class="col-md-6 form-group">
        <label for="gallery_image">Client Image for Gallery</label>
        <input type="file" name="gallery_image" class="form-control" id="gallery_image" accept="image/*" onchange="previewImage(event)" required>
    </div>

    
    
    <div class="col-md-6 form-group">
    <label for="other_image">Address (Light Bill, Gas Bill , Vera bill )</label>
    <input type="file" name="other_image" id="other_image" class="form-control" accept="image/*,application/pdf" multiple required>
     <small class="form-text text-muted">You can select multiple files (PDF, images).</small>
</div>
                                            </div>
                                        </div>
                                        <!-- /.card-body -->
                                        <div class="card-footer">
                                            <button type="submit" name="open_account" class="btn btn-success">Open iBanking Account</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- /.card -->
                            </div><!-- /.container-fluid -->
                </section>
                <!-- /.content -->
            </div>
        <?php } ?>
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
    <!-- bs-custom-file-input -->
    <script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="dist/js/demo.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            bsCustomFileInput.init();
        });
    </script>
</body>

</html>