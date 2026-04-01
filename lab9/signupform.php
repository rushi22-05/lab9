<?php
$title = "Sign Up Form";
include("includes/header.php");
?>

<main class="container">
    <div class="form-container">
        <h2 class="mb-4">Sign Up</h2>

        <form action="signup.php" method="post">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="firstname" class="form-label">First Name</label>
                    <input type="text" name="firstname" id="firstname" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="lastname" class="form-label">Last Name</label>
                    <input type="text" name="lastname" id="lastname" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">User Name</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                    <small id="password-message"></small>
                </div>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" name="address" id="address" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="city" class="form-label">City</label>
                    <input type="text" name="city" id="city" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="province" class="form-label">Province</label>
                    <input type="text" name="province" id="province" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="postalcode" class="form-label">Postal Code</label>
                    <input type="text" name="postalcode" id="postalcode" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-success">Sign Up</button>
        </form>
    </div>
</main>

<script src="js/passwordcheck.js"></script>

<?php include("includes/footer.php"); ?>