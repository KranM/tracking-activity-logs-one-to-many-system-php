<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Delete Job</title>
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
					<h1 class="page-title">Delete Repair Job</h1>
					<p class="page-subtitle">Are you sure you want to delete this job?</p>
				</div>
				<div class="nav-links">
					<a class="btn btn-primary" href="viewjobs.php?technician_id=<?php echo $_GET['technician_id']; ?>">Cancel</a>
				</div>
			</div>
			<?php $getJobByID = getJobByID($pdo, $_GET['job_id']); ?>
			<div class="delete-card">
				<h2>Device Name: <?php echo htmlspecialchars($getJobByID['device_name']) ?></h2>
				<h2>Status: <?php echo htmlspecialchars($getJobByID['status']) ?></h2>
				<h2>Issue Description: <?php echo htmlspecialchars($getJobByID['issue_description']) ?></h2>
				<h2>Repair Cost: PHP <?php echo htmlspecialchars($getJobByID['cost']) ?></h2>
				<h2>Assigned Technician: <?php echo htmlspecialchars($getJobByID['assigned_technician']) ?></h2>
				<h2>Date Added: <?php echo htmlspecialchars($getJobByID['date_added']) ?></h2>
				<h2>Date Completed: <?php echo htmlspecialchars($getJobByID['date_completed']) ?></h2>
				<div class="delete-actions">
					<a class="btn btn-primary" href="viewjobs.php?technician_id=<?php echo $_GET['technician_id']; ?>">Cancel</a>
					<form action="core/handleForms.php?job_id=<?php echo $_GET['job_id']; ?>&technician_id=<?php echo $_GET['technician_id']; ?>" method="POST">
						<input class="btn btn-danger" type="submit" name="deleteJobBtn" value="Delete">
					</form>
				</div>
			</div>
		</div>
	</div>
</body>
</html>