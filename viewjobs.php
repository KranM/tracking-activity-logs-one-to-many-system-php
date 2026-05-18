<?php 
require_once 'core/models.php';
require_once 'core/dbConfig.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>View Repair Jobs</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<div class="container-outer">
		<div class="parallelogram" style="transform: translate(-75%, 0%);"></div>
		<div class="parallelogram" style="transform: translate(0%, 0%);"></div>
		<div class="parallelogram" style="transform: translate(75%, 0%);"></div>
		<div class="container-inner wide">
			<div class="nav-bar">
				<div>
					<?php $getAllInfoByTechnicianID = getTechnicianByID($pdo, $_GET['technician_id']); ?>
					<h1 class="page-title">Repair Jobs</h1>
					<p class="page-subtitle">Technician: <?php echo htmlspecialchars($getAllInfoByTechnicianID['username']); ?></p>
				</div>
				<div class="nav-links">
					<a class="btn btn-primary" href="index.php">Return to Home</a>
				</div>
			</div>

			<div class="section-header">
				<h3>Add New Repair Job</h3>
			</div>
			<form action="core/handleForms.php?technician_id=<?php echo $_GET['technician_id']; ?>" method="POST">
				<p>
					<label for="deviceName">Device Name</label> 
					<input class="form-control" type="text" name="deviceName">
				</p>
				<p>
					<label for="status">Status</label> 
					<input class="form-control" type="text" name="status">
				</p>
				<p>
					<label for="issueDescription">Issue Description</label> 
					<input class="form-control" type="text" name="issueDescription">
				</p>
				<p>
					<label for="cost">Repair Cost (PHP)</label> 
					<input class="form-control" type="number" step="0.01" name="cost">
				</p>
				<p>
					<label></label>
					<input class="submit-btn" type="submit" name="insertNewJobBtn" value="Add">
				</p>
			</form>

			<div class="section-header">
				<h3>Job List</h3>
			</div>
			<table>
			  <tr>
			    <th>Job ID</th>
			    <th>Device Name</th>
			    <th>Status</th>
			    <th>Issue Description</th>
			    <th>Cost</th>
			    <th>Assigned Technician</th>
			    <th>Date Added</th>
			    <th>Date Completed</th>
				<th>Added By</th>
			    <th>Last Updated</th>
			    <th>Action</th>
			  </tr>
			  <?php $getJobsByTechnician = getJobsByTechnician($pdo, $_GET['technician_id']); ?>
			  <?php foreach ($getJobsByTechnician as $row) { ?>
			  <tr>
			  	<td><?php echo htmlspecialchars($row['job_id']); ?></td>	  	
			  	<td><?php echo htmlspecialchars($row['device_name']); ?></td>	  	
			  	<td><?php echo htmlspecialchars($row['status']); ?></td>	  	
			  	<td><?php echo htmlspecialchars($row['issue_description']); ?></td>
			  	<td>PHP <?php echo htmlspecialchars($row['cost']); ?></td>	  	
			  	<td><?php echo htmlspecialchars($row['assigned_technician']); ?></td>	  	
			  	<td><?php echo htmlspecialchars($row['date_added']); ?></td>
			  	<td><?php echo htmlspecialchars($row['date_completed']); ?></td>
			  	<td><?php echo htmlspecialchars($row['added_by']); ?></td>
			  	<td><?php echo htmlspecialchars($row['last_updated']); ?></td>
			  	<td>
			  		<a class="btn btn-warning" href="editjob.php?job_id=<?php echo $row['job_id']; ?>&technician_id=<?php echo $_GET['technician_id']; ?>">Edit</a>
			  		<a class="btn btn-danger" href="deletejob.php?job_id=<?php echo $row['job_id']; ?>&technician_id=<?php echo $_GET['technician_id']; ?>">Delete</a>
			  	</td>	  	
			  </tr>
			<?php } ?>
			</table>

		</div>
	</div>
</body>
</html>