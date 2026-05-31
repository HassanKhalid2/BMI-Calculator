function validateForm() {

    // Get values
    let name = document.getElementById("username").value.trim();
    let weight = document.getElementById("weight").value.trim();
    let height = document.getElementById("height").value.trim();

    // Clear previous errors
    document.getElementById("usernameError").textContent = "";
    document.getElementById("weightError").textContent = "";
    document.getElementById("heightError").textContent = "";

    let valid = true;

    // Validate name
    if (name === "") {
        document.getElementById("usernameError").textContent = "Name is required.";
        valid = false;
    }

    // Validate weight
    if (weight === "") {
        document.getElementById("weightError").textContent = "Weight is required.";
        valid = false;
    } else if (weight <= 0) {
        document.getElementById("weightError").textContent = "Weight must be greater than zero.";
        valid = false;
    }

    // Validate height
    if (height === "") {
        document.getElementById("heightError").textContent = "Height is required.";
        valid = false;
    } else if (height <= 0) {
        document.getElementById("heightError").textContent = "Height must be greater than zero.";
        valid = false;
    }

    // if invalid cannot submit
    if (!valid) {
        return false;
    }

    alert("Form submitted! Calculating BMI...");
    return true;
}
