<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: loginform.php');
}
$title = "Lab Solutions";
include 'includes/header.php';
?>
<main class="container mt-4">
    <h1>Lab Solutions</h1>
    <p>Welcome, <?php echo $_SESSION['username']; ?>!</p>
</main>
<?php include 'includes/footer.php'; ?>