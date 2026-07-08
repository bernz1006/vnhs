<?php
function saveDeviceToken($token) {
    // Replace with your database connection details
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "event_db";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare SQL statement to insert the token into the database
    $stmt = $conn->prepare("INSERT INTO device_tokens (token) VALUES (?)");
    $stmt->bind_param("s", $token);

    // Execute the SQL statement
    $stmt->execute();

    // Close the connection
    $stmt->close();
    $conn->close();

    // Show a message on the screen
    echo "<script>alert('Notifications Turn on Successfully. Please click ok.'); window.location.href = 'dashboard.php';</script>";
    exit(); // Stop further execution
}

// Check if the 'token' key is set in the $_POST array
if (isset($_POST['token'])) {
    // Get the token from the POST request
    $token = $_POST['token'];

    // Save the token to the database
    saveDeviceToken($token);
} else {
    echo "Token not found in POST request.";
}
?>
