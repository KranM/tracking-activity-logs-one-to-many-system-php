<?php  

// Function to register a new user in the system
function insertNewUser($pdo, $username, $password) {

	// Check if the username already exists
	$checkUserSql = "SELECT * FROM user_passwords WHERE username = ?";
	$checkUserSqlStmt = $pdo->prepare($checkUserSql);
	$checkUserSqlStmt->execute([$username]);

	// If no user is found with this username, proceed to insert
	if ($checkUserSqlStmt->rowCount() == 0) {

		$sql = "INSERT INTO user_passwords (username,password) VALUES(?,?)";
		$stmt = $pdo->prepare($sql);
		$executeQuery = $stmt->execute([$username, $password]);

		if ($executeQuery) {
			$_SESSION['message'] = "User successfully registered";
			return true;
		}

		else {
			$_SESSION['message'] = "An error occurred from the query";
		}

	}
	else {
		// User already exists
		$_SESSION['message'] = "User already exists";
	}

	
}


// Function to authenticate a user during login
function loginUser($pdo, $username, $password) {
	// Find user by username
	$sql = "SELECT * FROM user_passwords WHERE username=?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$username]);

	if ($executeQuery) {
		// If no user matches the username
		if ($stmt->rowCount() == 0) {
		$_SESSION['message'] = "Username doesn't exist from the database. You may consider registration first";
		return false;
		}

		// Fetch user data
		$userInfoRow = $stmt->fetch();
		$usernameFromDB = $userInfoRow['username']; 
		$passwordFromDB = $userInfoRow['password'];

		// Verify the provided password against the hashed password in the database
		if (password_verify($password, $passwordFromDB)) {
			$_SESSION['username'] = $usernameFromDB;
			$_SESSION['message'] = "Login successful!";
			return true;
		}

		else {
			$_SESSION['message'] = "Password is invalid, but user exists";
			return false;
		}
	}

	
	
return false;
}

// Function to retrieve all registered users
function getAllUsers($pdo) {
	$sql = "SELECT * FROM user_passwords";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();

	if ($executeQuery) {
		return $stmt->fetchAll();
	}

}

// Function to get a specific user by their ID
function getUserByID($pdo, $user_id) {
	$sql = "SELECT * FROM user_passwords WHERE user_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$user_id]);
	if ($executeQuery) {
		return $stmt->fetch();
	}
}


// Function to add a new technician (Parent Entity)
function insertTechnician($pdo, $username, $first_name, $last_name, 
	$date_of_birth, $specialization, $added_by) {

	$sql = "INSERT INTO technicians (username, first_name, last_name, 
		date_of_birth, specialization, added_by) VALUES(?,?,?,?,?,?)";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$username, $first_name, $last_name, 
		$date_of_birth, $specialization, $added_by]);

	if ($executeQuery) {
		// Log the creation of the technician
        logActivity($pdo, $added_by, 'CREATE', "Inserted new technician: $username");
		return true;
	}
}

// Function to update an existing technician's details
function updateTechnician($pdo, $username, $first_name, $last_name, 
	$date_of_birth, $specialization, $added_by, $technician_id) {

	$sql = "UPDATE technicians
				SET username = ?,
				    first_name = ?,
					last_name = ?,
					date_of_birth = ?, 
					specialization = ?,
                    added_by = ?
				WHERE technician_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$username, $first_name, $last_name, 
		$date_of_birth, $specialization, $added_by, $technician_id]);
	
	if ($executeQuery) {
		// Log the update action
        logActivity($pdo, $added_by, 'UPDATE', "Updated technician ID: $technician_id");
		return true;
	}
}

// Function to delete a technician and all their associated jobs (Cascade-like delete)
function deleteTechnician($pdo, $technician_id, $username) {
	// First, delete all child records (jobs) associated with this technician
	$deleteTechJobs = "DELETE FROM repair_jobs WHERE technician_id = ?";
	$deleteStmt = $pdo->prepare($deleteTechJobs);
	$executeDeleteQuery = $deleteStmt->execute([$technician_id]);

	if ($executeDeleteQuery) {
		// Then, delete the parent record (technician)
		$sql = "DELETE FROM technicians WHERE technician_id = ?";
		$stmt = $pdo->prepare($sql);
		$executeQuery = $stmt->execute([$technician_id]);

		if ($executeQuery) {
			// Log the deletion
            logActivity($pdo, $username, 'DELETE', "Deleted technician ID: $technician_id");
			return true;
		}
	}
}

// Function to get a list of all technicians
function getAllTechnicians($pdo) {
	$sql = "SELECT * FROM technicians";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

// Function to get details of a specific technician by ID
function getTechnicianByID($pdo, $technician_id) {
	$sql = "SELECT * FROM technicians WHERE technician_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$technician_id]);

	if ($executeQuery) {
		return $stmt->fetch();
	}
}

// Function to get all jobs assigned to a specific technician
function getJobsByTechnician($pdo, $technician_id) {
	$sql = "SELECT 
				repair_jobs.job_id AS job_id,
				repair_jobs.device_name AS device_name,
				repair_jobs.status AS status,
				repair_jobs.issue_description AS issue_description,
                repair_jobs.cost AS cost,
				repair_jobs.date_added AS date_added,
				repair_jobs.date_completed AS date_completed,
                repair_jobs.added_by AS added_by,
                repair_jobs.last_updated AS last_updated,
				CONCAT(technicians.first_name,' ',technicians.last_name) AS assigned_technician
			FROM repair_jobs
			JOIN technicians ON repair_jobs.technician_id = technicians.technician_id
			WHERE repair_jobs.technician_id = ? 
			";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$technician_id]);
	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

// Function to insert a new repair job for a technician
function insertJob($pdo, $device_name, $status, $issue_description, $cost, $technician_id, $added_by) {
	$sql = "INSERT INTO repair_jobs (device_name, status, issue_description, cost, technician_id, added_by) VALUES (?,?,?,?,?,?)";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$device_name, $status, $issue_description, $cost, $technician_id, $added_by]);
	if ($executeQuery) {
		// Log the creation of the job
        logActivity($pdo, $added_by, 'CREATE', "Inserted new job: $device_name");
		return true;
	}
}

// Function to get a specific job by its ID
function getJobByID($pdo, $job_id) {
	$sql = "SELECT 
				repair_jobs.job_id AS job_id,
				repair_jobs.device_name AS device_name,
				repair_jobs.status AS status,
				repair_jobs.issue_description AS issue_description,
                repair_jobs.cost AS cost,
				repair_jobs.date_added AS date_added,
				repair_jobs.date_completed AS date_completed,
				CONCAT(technicians.first_name,' ',technicians.last_name) AS assigned_technician
			FROM repair_jobs
			JOIN technicians ON repair_jobs.technician_id = technicians.technician_id
			WHERE repair_jobs.job_id  = ? 
			GROUP BY repair_jobs.device_name";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$job_id]);
	if ($executeQuery) {
		return $stmt->fetch();
	}
}

// Function to update details of an existing job
function updateJob($pdo, $device_name, $status, $issue_description, $cost, $added_by, $job_id) {
    
	// If the job is marked as Completed, record the current timestamp
    if ($status == 'Completed') {
        $sql = "UPDATE repair_jobs
                SET device_name = ?,
                    status = ?,
                    issue_description = ?,
                    cost = ?,
                    added_by = ?,
                    date_completed = CURRENT_TIMESTAMP
                WHERE job_id = ?";
    } else {
		// If not, clear the completion date
        $sql = "UPDATE repair_jobs
                SET device_name = ?,
                    status = ?,
                    issue_description = ?,
                    cost = ?,
                    added_by = ?,
                    date_completed = NULL
                WHERE job_id = ?";
    }

    $stmt = $pdo->prepare($sql);
    $executeQuery = $stmt->execute([$device_name, $status, $issue_description, $cost, $added_by, $job_id]);

    if ($executeQuery) {
		// Log the update action
        logActivity($pdo, $added_by, 'UPDATE', "Updated job ID: $job_id");
        return true;
    }
}

// Function to delete a specific job
function deleteJob($pdo, $job_id, $username) {
	$sql = "DELETE FROM repair_jobs WHERE job_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$job_id]);
	if ($executeQuery) {
		// Log the deletion action
        logActivity($pdo, $username, 'DELETE', "Deleted job ID: $job_id");
		return true;
	}
}

// Utility function to log user actions to the activity_logs table
function logActivity($pdo, $username, $action_made, $details) {
    $sql = "INSERT INTO activity_logs (username, action_made, details) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $action_made, $details]);
}

// Function to search across both technicians (Parent) and repair jobs (Child)
function searchRecords($pdo, $searchQuery) {
    $sql = "SELECT 
                technicians.technician_id,
                technicians.username,
                technicians.first_name,
                technicians.last_name,
                technicians.specialization,
                repair_jobs.job_id,
                repair_jobs.device_name,
                repair_jobs.status,
                repair_jobs.issue_description
            FROM technicians
			/* Use LEFT JOIN to show technicians even if they don't have jobs */
            LEFT JOIN repair_jobs ON technicians.technician_id = repair_jobs.technician_id
            WHERE technicians.first_name LIKE ? 
               OR technicians.last_name LIKE ? 
               OR technicians.specialization LIKE ?
               OR repair_jobs.device_name LIKE ? 
               OR repair_jobs.status LIKE ?";
    
	$stmt = $pdo->prepare($sql);
	// Add wildcard symbols for partial matching
    $searchParam = "%" . $searchQuery . "%";
    $stmt->execute([$searchParam, $searchParam, $searchParam, $searchParam, $searchParam]);
    return $stmt->fetchAll();
}

// Function to fetch all activity logs ordered by most recent
function getAllLogs($pdo) {
    $sql = "SELECT * FROM activity_logs ORDER BY date_added DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

?>