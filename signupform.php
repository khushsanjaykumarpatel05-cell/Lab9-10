<?php
$title = "Sign Up";
include 'includes/header.php';
?>
<main class="container mt-4">
    <h2>Sign Up</h2>
    <form action="signup.php" method="POST">
        <div class="row mb-3">
            <div class="col">
                <label for="firstname" class="form-label">First Name</label>
                <input type="text" class="form-control" id="firstname" name="firstname" required>
            </div>
            <div class="col">
                <label for="lastname" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="lastname" name="lastname" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label for="username" class="form-label">User Name</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="col">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="col">
                <label for="confirmpassword" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" required>
            </div>
        </div>
        <span id="passwordMessage" class="text-danger"></span>
        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" id="address" name="address" required>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" id="city" name="city" required>
            </div>
            <div class="col">
                <label for="province" class="form-label">Province</label>
                <input type="text" class="form-control" id="province" name="province" required>
            </div>
            <div class="col">
                <label for="postalcode" class="form-label">Postal Code</label>
                <input type="text" class="form-control" id="postalcode" name="postalcode" required>
            </div>
        </div>
        <button type="submit" class="btn btn-info">Sign Up</button>
    </form>
</main>
<script src="js/passwordcheck.js"></script>
<?php include 'includes/footer.php'; ?>