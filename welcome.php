<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: loginform.php');
}
$title = "Welcome";
include 'includes/header.php';
?>
<main class="container mt-4">
    <h1>Welcome to Algoma University!</h1>
    <p>You have successfully registered, <?php echo $_SESSION['username']; ?>!</p>
</main>
<?php include 'includes/footer.php'; ?>