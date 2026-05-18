<?php require_once 'core/models.php'; ?>
<?php require_once 'core/dbConfig.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit Job</title>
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
					<h1 class="page-title">Edit Repair Job</h1>
				</div>
				<div class="nav-links">
					<a class="btn btn-primary" href="viewjobs.php?technician_id=<?php echo $_GET['technician_id']; ?>">Back to Jobs</a>
				</div>
			</div>

			<?php $getJobByID = getJobByID($pdo, $_GET['job_id']); ?>
			<form action="core/handleForms.php?job_id=<?php echo $_GET['job_id']; ?>&technician_id=<?php echo $_GET['technician_id']; ?>" method="POST">
				<p>
					<label for="deviceName">Device Name</label> 
					<input class="form-control" type="text" name="deviceName" 
					value="<?php echo htmlspecialchars($getJobByID['device_name']); ?>">
				</p>
				<p>
					<label for="status">Status</label> 
					<input class="form-control" type="text" name="status" 
					value="<?php echo htmlspecialchars($getJobByID['status']); ?>">
				</p>
				<p>
					<label for="issueDescription">Issue Description</label> 
					<input class="form-control" type="text" name="issueDescription" 
					value="<?php echo htmlspecialchars($getJobByID['issue_description']); ?>">
				</p>
				<p>
					<label for="cost">Repair Cost (PHP)</label> 
					<input class="form-control" type="number" step="0.01" name="cost" 
					value="<?php echo htmlspecialchars($getJobByID['cost']); ?>">
				</p>
				<p>
					<label></label>
					<input class="submit-btn" type="submit" name="editJobBtn" value="Save">
				</p>
			</form>

		</div>
	</div>
</body>
</html>