<?php
session_start();
include('conf/config.php');

// Function to generate a random client number
function generateClientNumber() {
    $length = 4;
    return 'iBank-CLIENT-' . substr(str_shuffle('0123456789'), 1, $length);
}

// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to validate client contact number
function validatePhoneNumber($phone) {
    return preg_match("/^\d{10}$/", $phone); // 10-digit phone number validation
}

// Function to validate password strength
function validatePassword($password) {
    $min_length = 8;
    $uppercase_regex = '/[A-Z]/';
    $lowercase_regex = '/[a-z]/';
    $number_regex = '/[0-9]/';
    $special_char_regex = '/[^A-Za-z0-9]/';

    if (strlen($password) < $min_length) {
        return "Password must be at least $min_length characters long";
    }
    if (!preg_match($uppercase_regex, $password)) {
        return "Password must contain at least one uppercase letter";
    }
    if (!preg_match($lowercase_regex, $password)) {
        return "Password must contain at least one lowercase letter";
    }
    if (!preg_match($number_regex, $password)) {
        return "Password must contain at least one number";
    }
    if (!preg_match($special_char_regex, $password)) {
        return "Password must contain at least one special character";
    }
    return true;
}

// Register new account
if (isset($_POST['create_account'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = sha1(md5($_POST['password'])); // Note: Consider using password_hash instead
    $address  = $_POST['address'];
    $client_number = generateClientNumber();

    if (!validateEmail($email)) {
        $err = "Invalid email address";
    } elseif (!validatePhoneNumber($phone)) {
        // $err_phone = "Invalid client contact number. Please enter a 10-digit phone number."; // ✅ SERVER-SIDE
    } else {
        $password_validation = validatePassword($_POST['password']);
        if ($password_validation !== true) {
            $err_password = $password_validation; // ✅ SERVER-SIDE
        } else {
            // Check if email already exists
            $check = "SELECT email FROM iB_clients WHERE email = ?";
            $stmt = $mysqli->prepare($check);
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $err = "Email already registered. Please login.";
            } else {
                // Insert Captured information to a database table
                $query = "INSERT INTO iB_clients (name, client_number, phone, email, password, address) VALUES (?,?,?,?,?,?)";
                $stmt = $mysqli->prepare($query);
                $stmt->bind_param('ssssss', $name, $client_number, $phone, $email, $password, $address);
                if ($stmt->execute()) {
                    $success = "Account Created";
                } else {
                    $err = "Please Try Again Or Try Later";
                }
            }
        }
    }
}

// Retrieve system settings
$ret = "SELECT * FROM iB_SystemSettings ";
$stmt = $mysqli->prepare($ret);
$stmt->execute();
$res = $stmt->get_result();
while ($auth = $res->fetch_object()) {
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $auth->sys_name; ?> - Sign Up</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .login-box { width: 400px; margin: auto; margin-top: 100px; }
        .login-logo { font-size: 24px; font-weight: bold; text-align: center; margin-bottom: 20px; }
        .login-card-body { padding: 20px; }
        .btn-success { background-color: #28a745; border-color: #28a745; }
        .btn-success:hover { background-color: #218838; border-color: #1e7e34; }
        .error-text { color: red; font-size: 14px; margin-top: -10px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="login-logo">
            <?php echo $auth->sys_name; ?> - Sign Up
        </div>
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign Up</p>
                <?php if(isset($err)) { ?><div class="alert alert-danger"><?php echo $err; ?></div><?php } ?>
                <?php if(isset($success)) { ?><div class="alert alert-success"><?php echo $success; ?></div><?php } ?>
                
                <form method="post" id="signupForm">
                    <div class="input-group mb-3">
                        <input type="text" name="name" required class="form-control" placeholder="Full Name">
                    </div>
                    <div class="input-group mb-3">
                        <input type="text" name="phone" id="phone" required class="form-control" placeholder="Phone Number">
                    </div>
                    <div id="phoneError" class="error-text"></div> <!-- ✅ LIVE ERROR -->

                    <div class="input-group mb-3">
                        <input type="text" name="address" required class="form-control" placeholder="Address">
                    </div>
                    <div class="input-group mb-3">
                        <input type="email" name="email" required class="form-control" placeholder="Email Id">
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password" id="password" required class="form-control" placeholder="Password">
                    </div>
                    <div id="passwordError" class="error-text"></div> <!-- ✅ LIVE ERROR -->

                    <?php if(isset($err_phone)) { ?><div class="error-text"><?php echo $err_phone; ?></div><?php } ?>
                    <?php if(isset($err_password)) { ?><div class="error-text"><?php echo $err_password; ?></div><?php } ?>

                    <div class="row">
                        <div class="col-8"></div>
                        <div class="col-4">
                            <button type="submit" name="create_account" class="btn btn-success btn-block">Sign Up</button>
                        </div>
                    </div>
                </form>
                
                <p class="mb-0">
                    <a href="pages_client_index.php" class="text-center">Login</a>
                </p>
            </div>
        </div>
    </div>
    
    <!-- ✅ LIVE VALIDATION SCRIPT -->
    <script>
        document.getElementById("phone").addEventListener("input", function() {
            let phone = this.value;
            let errorDiv = document.getElementById("phoneError");
            if (!/^\d{10}$/.test(phone)) {
                errorDiv.textContent = "Phone number must be exactly 10 digits";
            } else {
                errorDiv.textContent = "";
            }
        });

        document.getElementById("password").addEventListener("input", function() {
            let password = this.value;
            let errorDiv = document.getElementById("passwordError");
            let rules = [
                { regex: /.{8,}/, message: "At least 8 characters" },
                { regex: /[A-Z]/, message: "At least 1 uppercase letter" },
                { regex: /[a-z]/, message: "At least 1 lowercase letter" },
                { regex: /[0-9]/, message: "At least 1 number" },
                { regex: /[^A-Za-z0-9]/, message: "At least 1 special character" }
            ];
            let errors = rules.filter(r => !r.regex.test(password)).map(r => r.message);
            errorDiv.textContent = errors.join(", ");
        });
    </script>
</body>
</html>
<?php } ?>
