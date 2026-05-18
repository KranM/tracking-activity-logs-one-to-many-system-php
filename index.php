<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php'; 

if (!isset($_SESSION['username'])) {
	header("Location: login.php");
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Electronics Repair System</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<div class="container-outer" style="padding: 30px;">
		<div class="parallelogram" style="transform: translate(-75%, 0%);"></div>
		<div class="parallelogram" style="transform: translate(0%, 0%);"></div>
		<div class="parallelogram" style="transform: translate(75%, 0%);"></div>
		<div class="container-inner wide" style="background-color: rgba(255, 255, 255, 0.95);">
			<div class="nav-bar">
				<div>
					<h1 class="page-title">Kris' Electronics Repair Shop</h1>
					<p class="page-subtitle">Electronics Repair System Dashboard</p>
				</div>
				<div class="nav-links">
					<?php if (isset($_SESSION['username'])) { ?>
						<span>Hello, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                        <a class="btn btn-primary" href="activitylogs.php">Activity Logs</a>
						<a class="btn btn-danger" href="core/handleForms.php?logoutAUser=1">Logout</a>
					<?php } else { echo "<span>No user logged in</span>";} ?>
				</div>
			</div>

			<div class="section-header">
				<h3>Users List</h3>
			</div>
			<ul class="user-list">
				<?php $getAllUsers = getAllUsers($pdo); ?>
				<?php foreach ($getAllUsers as $row) { ?>
					<li>
						<a href="viewuser.php?user_id=<?php echo $row['user_id']; ?>"><?php echo htmlspecialchars($row['username']); ?></a>
					</li>
				<?php } ?>
			</ul>

			<div class="section-header">
				<h3>Add New Technician</h3>
			</div>
			<form action="core/handleForms.php" method="POST">
				<p>
					<label for="username">Username</label> 
					<input class="form-control" type="text" name="username">
				</p>
				<p>
					<label for="firstName">First Name</label> 
					<input class="form-control" type="text" name="firstName">
				</p>
				<p>
					<label for="lastName">Last Name</label> 
					<input class="form-control" type="text" name="lastName">
				</p>
				<p>
					<label for="dateOfBirth">Date of Birth</label> 
					<input class="form-control" type="date" name="dateOfBirth">
				</p>
				<p>
					<label for="specialization">Specialization</label> 
					<input class="form-control" type="text" name="specialization">
				</p>
				<p>
					<label></label>
					<input class="submit-btn" type="submit" name="insertTechnicianBtn" value="Add">
				</p>
			</form>

			<div class="section-header">
				<h3>Technicians</h3>
			</div>
			<div class="search-section" style="">
				<form action="search.php" method="GET" style="display: flex; gap: 20px; align-items: center;">
					<input type="text" name="query" placeholder="Search technicians or jobs..." class="form-control" style="flex: 2; padding: 10px; margin-right: 10px; width: 50%;" required>
					<input type="submit" value="Search" class="btn btn-primary">
				</form>
			</div>
			<?php $getAllTechnicians = getAllTechnicians($pdo); ?>
			<?php foreach ($getAllTechnicians as $row) { ?>
			<div class="tech-card">
				<h3>Username: <?php echo htmlspecialchars($row['username']); ?></h3>
				<h3>First Name: <?php echo htmlspecialchars($row['first_name']); ?></h3>
				<h3>Last Name: <?php echo htmlspecialchars($row['last_name']); ?></h3>
				<h3>Date Of Birth: <?php echo htmlspecialchars($row['date_of_birth']); ?></h3>
				<h3>Specialization: <?php echo htmlspecialchars($row['specialization']); ?></h3>
				<h3>Date Added: <?php echo htmlspecialchars($row['date_added']); ?></h3>
				<h3>Added By: <?php echo htmlspecialchars($row['added_by']); ?></h3>
				<h3>Last Updated: <?php echo htmlspecialchars($row['last_updated']); ?></h3>

				<div class="card-actions">
					<a class="btn btn-primary" href="viewjobs.php?technician_id=<?php echo $row['technician_id']; ?>">View</a>
					<a class="btn btn-warning" href="edittechnician.php?technician_id=<?php echo $row['technician_id']; ?>">Edit</a>
					<a class="btn btn-danger" href="deletetechnician.php?technician_id=<?php echo $row['technician_id']; ?>">Delete</a>
				</div>
			</div> 
			<?php } ?>

		</div>
	</div>
</body>
</html>