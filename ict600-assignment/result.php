<?php
include 'includes/header.php';

// Block direct access without data
if (!isset($_SESSION['bmi']) || !isset($_SESSION['status'])) {
    die("No BMI result found. Please submit the form first. <br><a href='form.php'>Go to Form</a>");
}

$bmi = $_SESSION['bmi'];
$status = $_SESSION['status'];
?>


<main>
    <section class="profile-container">
        <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>

        <p><strong>Your BMI:</strong> <?php echo $_SESSION['bmi']; ?></p>
        <p><strong>Status:</strong> <?php echo $_SESSION['status']; ?></p>

        <button onclick="window.location.href='form.php'" style="margin-top:20px; display:inline-block;">Calculate Again</button>
    </section>
</main>
<!-- Footer -->
<?php include 'includes/footer.php'; ?>