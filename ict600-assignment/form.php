<?php
include 'includes/header.php';
?>

<main>
    <section class="profile-container">
        <h1>BMI Calculator</h1>
        <p>Enter your details below:</p>

        <form action="process.php" method="POST" onsubmit="return validateForm()">

            <label for="username">Your Name:</label>
            <input type="text" id="username" name="username" placeholder="Enter your name">
            <div id="usernameError" class="text-danger"></div>
            <br>

            <label for="weight">Weight (kg):</label>
            <input type="number" id="weight" name="weight" placeholder="Enter weight">
            <div id="weightError" class="text-danger"></div>
            <br>

            <label for="height">Height (cm):</label>
            <input type="number" id="height" name="height" placeholder="Enter height">
            <div id="heightError" class="text-danger"></div>
            <br>
            <button type="submit">Calculate BMI</button>
        </form>

    </section>
</main>
<!-- Footer -->
<?php include 'includes/footer.php'; ?>

