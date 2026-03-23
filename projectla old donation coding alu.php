<?php
session_start();
include('../admin/includes/dbconnection.php');

if (strlen($_SESSION['alumniid']) == 0) {
    header('location:logout.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $alumni_name = $_POST['alumni_name'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $account_number = $_POST['account_number'];
    $ifsc_code = $_POST['ifsc_code'];
    $branch_name = $_POST['branch_name'];
    $alumniid = $_SESSION['alumniid'];

    // Insert donation into the database
    $sql = "INSERT INTO tbldonations (AlumniID, AlumniName, Amount, PaymentMethod, AccountNumber, IFSCCode, BranchName) 
            VALUES (:alumniid, :alumni_name, :amount, :payment_method, :account_number, :ifsc_code, :branch_name)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':alumniid', $alumniid, PDO::PARAM_STR);
    $query->bindParam(':alumni_name', $alumni_name, PDO::PARAM_STR);
    $query->bindParam(':amount', $amount, PDO::PARAM_STR);
    $query->bindParam(':payment_method', $payment_method, PDO::PARAM_STR);
    $query->bindParam(':account_number', $account_number, PDO::PARAM_STR);
    $query->bindParam(':ifsc_code', $ifsc_code, PDO::PARAM_STR);
    $query->bindParam(':branch_name', $branch_name, PDO::PARAM_STR);

    if ($query->execute()) {
        $success = "Thank you for your donation!";
    } else {
        $error = "There was an error processing your donation. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate - College Alumni System</title>
    <link rel="stylesheet" href="../admin/css/bootstrap.min.css">
    <link rel="stylesheet" href="../admin/style.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center mt-5">Make a Donation</h2>
                <?php if (isset($success)) { ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php } ?>
                <?php if (isset($error)) { ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php } ?>
                <form method="POST" action="donate.php">
                    <!-- Alumni Name -->
                    <div class="form-group">
                        <label for="alumni_name">Alumni Name</label>
                        <input type="text" class="form-control" id="alumni_name" name="alumni_name" required>
                    </div>

                    <!-- Amount -->
                    <div class="form-group">
                        <label for="amount">Amount</label>
                        <input type="number" class="form-control" id="amount" name="amount" required>
                    </div>

                    <!-- Payment Method -->
                    <div class="form-group">
                        <label for="payment_method">Payment Method</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <option value="Credit Card">Credit Card</option>
                            <option value="PayPal">PayPal</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <!-- Account Number -->
                    <div class="form-group">
                        <label for="account_number">Account Number</label>
                        <input type="text" class="form-control" id="account_number" name="account_number" required>
                    </div>

                    <!-- IFSC Code -->
                    <div class="form-group">
                        <label for="ifsc_code">IFSC Code</label>
                        <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" required>
                    </div>

                    <!-- Branch Name -->
                    <div class="form-group">
                        <label for="branch_name">Branch Name</label>
                        <input type="text" class="form-control" id="branch_name" name="branch_name" required>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary btn-block">Donate Now</button>
                </form>
                <div class="text-center mt-3">
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>