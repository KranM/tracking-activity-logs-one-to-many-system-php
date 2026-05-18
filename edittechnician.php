<?php require_once 'core/handleForms.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit Technician</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<div class="container-outer">
		<div class="parallelogram" style="transform: translate(-75%, 0%);"></div>
		<div class="parallelogram" style="transform: translate(0%, 0%);"></div>
		<div class="parallelogram" style="transform: translate(75%, 0%);"></div>
		<div class="container-inner">
			<div class="nav-bar">
				<div>
					<h1 class="page-title">Edit Technician</h1>
				</div>
				<div class="nav-links">
					<a class="btn btn-primary" href="index.php">Back to Home</a>
				</div>
			</div>

			<?php $getTechnicianByID = getTechnicianByID($pdo, $_GET['technician_id']); ?>
			<form action="core/handleForms.php?technician_id=<?php echo $_GET['technician_id']; ?>" method="POST">
				<p>
					<label for="username">Username</label> 
					<input class="form-control" type="text" name="username" value="<?php echo htmlspecialchars($getTechnicianByID['username']); ?>">
				</p>
				<p>
					<label for="firstName">First Name</label> 
					<input class="form-control" type="text" name="firstName" value="<?php echo htmlspecialchars($getTechnicianByID['first_name']); ?>">
				</p>
				<p>
					<label for="lastName">Last Name</label> 
					<input class="form-control" type="text" name="lastName" value="<?php echo htmlspecialchars($getTechnicianByID['last_name']); ?>">
				</p>
				<p>
					<label for="dateOfBirth">Date of Birth</label> 
					<input class="form-control" type="date" name="dateOfBirth" value="<?php echo htmlspecialchars($getTechnicianByID['date_of_birth']); ?>">
				</p>
				<p>
					<label for="specialization">Specialization</label> 
					<input class="form-control" type="text" name="specialization" value="<?php echo htmlspecialchars($getTechnicianByID['specialization']); ?>">
				</p>
				<p>
					<label></label>
					<input class="submit-btn" type="submit" name="editTechnicianBtn" value="Save">
				</p>
			</form>

		</div>
	</div>
</body>
</html>