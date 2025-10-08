<?php
// Start the session to manage user state
session_start();

// Include the database connection file
include 'dbconnection.php';

// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get and sanitize user input
    $username = $_POST['username'];
    $password = $_POST['password']; // Note: Password is still being stored/checked in plain text based on your original SQL, 
                                    // but using prepared statements is the first step toward security.
                                    // For a real-world app, you MUST use password_hash() and password_verify().

    // 1. Prepare the SQL statement to prevent SQL Injection
    $stmt = $conn->prepare("SELECT username FROM users WHERE username = ? AND password = ?");
    
    // Check if preparation was successful
    if ($stmt === false) {
        // Log the error (in a real app) and inform the user
        // For this context, we will simply redirect to avoid showing server details
        error_log("SQL Prepare failed: " . $conn->error);
        header("Location: index.html?error=db");
        exit();
    }

    // 2. Bind the parameters (s for string)
    $stmt->bind_param("ss", $username, $password);

    // 3. Execute the statement
    $stmt->execute();
    
    // 4. Get the result
    $result = $stmt->get_result();

    // Check if exactly one row was returned (successful login)
    if ($result->num_rows == 1) {
        // Authentication successful: Set session variables
        $_SESSION['username'] = $username;
        $_SESSION['last_activity'] = time(); // Set initial activity time for session timeout
        
        // Redirect to the protected dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        // Authentication failed: Redirect back to the login page with an error flag
        header("Location: index.html?error=invalid");
        exit();
    }
    
    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    // If someone tries to access this page directly (not via POST), redirect them
    header("Location: index.html");
    exit();
}
?>
