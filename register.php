<?php
include('./admin/db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $fullname = trim($_POST['fullname']);
    $yearSection = trim($_POST['year_section']);
    $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);

    // Check if username already exists
    $stmt = $conn->prepare("SELECT id FROM tbl_accounts WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Username already exists.']);
    } else {
        // Insert new account
        $stmt = $conn->prepare("INSERT INTO tbl_accounts (username, password, fullname, year_section) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $password, $fullname, $yearSection);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Registration successful!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Registration failed: ' . $stmt->error]);
        }
    }

    $stmt->close();
    $conn->close();
}
?>
