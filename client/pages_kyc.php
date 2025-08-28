<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$client_id = $_SESSION['client_id'];
$msg = "";
 
if (isset($_POST['submit_kyc'])) {
    $pan = strtoupper(trim($_POST['pan_number']));
    $aadhaar = trim($_POST['aadhaar_number']);

    // ✅ PAN format validation (e.g. ABCDE1234F)
    if (!preg_match("/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/", $pan)) {
        $msg = "❌ Invalid PAN format. Example: ABCDE1234F";
    }
    // ✅ Aadhaar validation (12 digits)
    elseif (!preg_match("/^[0-9]{12}$/", $aadhaar)) {
        $msg = "❌ Invalid Aadhaar number. It must be 12 digits.";
    } else {
        // ✅ Insert into database
        $stmt = $mysqli->prepare("INSERT INTO ib_kyc (client_id, pan_number, aadhaar_number, status) VALUES (?, ?, ?, 'Pending')");
        $stmt->bind_param("iss", $client_id, $pan, $aadhaar);

        if ($stmt->execute()) {
            $msg = "✅ KYC submitted successfully. Status: Pending Verification.";
        } else {
            $msg = "⚠️ Error saving KYC details.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>KYC Verification</title>
    <link rel="stylesheet" href="plugins/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>KYC Verification</h4>
        </div>
        <div class="card-body">
            <?php if ($msg != "") { ?>
                <div class="alert alert-info"><?php echo $msg; ?></div>
            <?php } ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="pan_number">PAN Card Number</label>
                    <input type="text" class="form-control" name="pan_number" placeholder="Enter PAN (ABCDE1234F)" required>
                </div>

                <div class="form-group">
                    <label for="aadhaar_number">Aadhaar Number</label>
                    <input type="text" class="form-control" name="aadhaar_number" placeholder="Enter 12-digit Aadhaar" required>
                </div>

                <!-- <button type="submit" name="submit_kyc" class="btn btn-success mt-3">Submit KYC</button> -->
            </form>
        </div>
    </div>
</div>

<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
