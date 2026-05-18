<?php require_once 'core/models.php'; ?>
<?php require_once 'core/dbConfig.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Delete Technician</title>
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
					<h1 class="page-title">Delete Technician</h1>
					<p class="page-subtitle">Are you sure you want to delete this technician?</p>
				</div>
				<div class="nav-links">
					<a class="btn btn-primary" href="index.php">Cancel</a>
				</div>
			</div>
			<?php $getTechnicianByID = getTechnicianByID($pdo, $_GET['technician_id']); ?>
			<div class="delete-card">
				<h2>Username: <?php echo htmlspecialchars($getTechnicianByID['username']); ?></h2>
				<h2>First Name: <?php echo htmlspecialchars($getTechnicianByID['first_name']); ?></h2>
				<h2>Last Name: <?php echo htmlspecialchars($getTechnicianByID['last_name']); ?></h2>
				<h2>Date Of Birth: <?php echo htmlspecialchars($getTechnicianByID['date_of_birth']); ?></h2>
				<h2>Specialization: <?php echo htmlspecialchars($getTechnicianByID['specialization']); ?></h2>
				<h2>Date Added: <?php echo htmlspecialchars($getTechnicianByID['date_added']); ?></h2>
				<div class="delete-actions">
					<a class="btn btn-primary" href="index.php">Cancel</a>
					<form action="core/handleForms.php?technician_id=<?php echo $_GET['technician_id']; ?>" method="POST">
						<input class="btn btn-danger" type="submit" name="deleteTechnicianBtn" value="Delete">
					</form>
				</div>
			</div>
		</div>
	</div>
</body>
</html>