<?php
// Include required files for database connection, DB logic (models), and input validation
require_once 'dbConfig.php'; 
require_once 'models.php';
require_once 'validate.php';

// Check if the user is trying to register a new account
if (isset($_POST['registerUserBtn'])) {

	// Sanitize inputs to prevent malicious code injection (XSS)
	$username = sanitizeInput($_POST['username']);
	$password = $_POST['password'];

	// Make sure fields are not empty before proceeding
	if (!empty($username) && !empty($password)) {
		
		// Validate password strength (needs upper, lower, numeric, and >= 8 chars)
		if (!validatePassword($password)) {
			$_SESSION['message'] = "Password must be at least 8 characters long and contain uppercase, lowercase, and numeric characters.";
			header("Location: ../register.php");
			exit();
		}

		// Hash the password securely before saving it to the database
		$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
		
		// Call model function to insert the user into the database
		$insertQuery = insertNewUser($pdo, $username, $hashedPassword);

		// Redirect depending on success or failure of the insertion
		if ($insertQuery) {
			header("Location: ../login.php");
			 exit();
		}
		else {
			header("Location: ../register.php");
			 exit();
		}
	}

	else {
		// Set error message if fields are empty
		$_SESSION['message'] = "Please make sure the input fields 
		are not empty for registration!";

		header("Location: ../login.php");
	}
}

// Check if the user is trying to log in
if (isset($_POST['loginUserBtn'])) {
	$username = sanitizeInput($_POST['username']);
	$password = $_POST['password'];

	// Check if the input fields are not empty
	if (!empty($username) && !empty($password)) {

		// Call function to verify user credentials
		$loginQuery = loginUser($pdo, $username, $password);
	
		// If credentials match, redirect to the dashboard
		if ($loginQuery) {
			header("Location: ../index.php");
			exit();
		}
		else {
			// Redirect to the login page
			header("Location: ../login.php");
			exit();
		}

	}

	else {
		$_SESSION['message'] = "Please make sure the input fields 
		are not empty for the login!";
		header("Location: ../login.php");
		 exit();
	}
 
}

// Handle user logout action
if (isset($_GET['logoutAUser'])) {
	// Unset session variables and destroy the session
	unset($_SESSION['username']);
	unset($_SESSION['message']);
	session_destroy();
	header('Location: ../login.php');
	 exit();
}



// Check if adding a new technician
if (isset($_POST['insertTechnicianBtn'])) {
	// Get the username of the person who is currently logged in
    $added_by = $_SESSION['username'];
	
	// Sanitize form inputs
    $username = sanitizeInput($_POST['username']);
    $firstName = sanitizeInput($_POST['firstName']);
    $lastName = sanitizeInput($_POST['lastName']);
    $dateOfBirth = sanitizeInput($_POST['dateOfBirth']);
    $specialization = sanitizeInput($_POST['specialization']);

	// Insert into the database using the model function
    $query = insertTechnician($pdo, $username, $firstName, $lastName, $dateOfBirth, $specialization, $added_by);

    if ($query) {
        header("Location: ../index.php");
        exit();
    }
    else {
        echo "Insertion failed";
    }
}

// Check if editing an existing technician
if (isset($_POST['editTechnicianBtn'])) {
	// Sanitize form inputs
    $username = sanitizeInput($_POST['username']);
	$firstName = sanitizeInput($_POST['firstName']);
	$lastName = sanitizeInput($_POST['lastName']);
	$dateOfBirth = sanitizeInput($_POST['dateOfBirth']);
	$specialization = sanitizeInput($_POST['specialization']);

	// Call the function in the model to update the specific record in the database
	$query = updateTechnician($pdo, $username, $firstName, $lastName, 
		$dateOfBirth, $specialization, $_SESSION['username'], $_GET['technician_id']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Edit failed";
	}
}

// Check if deleting a technician
if (isset($_POST['deleteTechnicianBtn'])) {
	// Call delete function, passing the logged-in user so the action can be recorded in the activity logs
	$query = deleteTechnician($pdo, $_GET['technician_id'], $_SESSION['username']);

	if ($query) {
		header("Location: ../index.php");
		exit();
	}
	else {
		echo "Deletion failed";
	}
}

// Check if adding a new repair job for a specific technician
if (isset($_POST['insertNewJobBtn'])) {
	// Sanitize inputs
	$deviceName = sanitizeInput($_POST['deviceName']);
	$status = sanitizeInput($_POST['status']);
	$issueDescription = sanitizeInput($_POST['issueDescription']);
	$cost = sanitizeInput($_POST['cost']);

	// Insert the job and link it to the technician using the technician_id from URL
	$query = insertJob($pdo, $deviceName, $status, $issueDescription, $cost, $_GET['technician_id'], $_SESSION['username']);

	if ($query) {
		header("Location: ../viewjobs.php?technician_id=" .$_GET['technician_id']);
		exit();
	}
	else {
		echo "Insertion failed";
	}
}

// Check if editing an existing repair job
if (isset($_POST['editJobBtn'])) {
	$deviceName = sanitizeInput($_POST['deviceName']);
	$status = sanitizeInput($_POST['status']);
	$issueDescription = sanitizeInput($_POST['issueDescription']);
	$cost = sanitizeInput($_POST['cost']);

	// Update the specific job using its job_id
	$query = updateJob($pdo, $deviceName, $status, $issueDescription, $cost, $_SESSION['username'], $_GET['job_id']);

	if ($query) {
		header("Location: ../viewjobs.php?technician_id=" .$_GET['technician_id']);
		exit();
	}
	else {
		echo "Update failed";
	}
}

// Check if deleting a repair job
if (isset($_POST['deleteJobBtn'])) {
	// Call delete model and pass username for logging
	$query = deleteJob($pdo, $_GET['job_id'], $_SESSION['username']);

	if ($query) {
		header("Location: ../viewjobs.php?technician_id=" .$_GET['technician_id']);
		exit();
	}
	else {
		echo "Deletion failed";
	}
}

?>