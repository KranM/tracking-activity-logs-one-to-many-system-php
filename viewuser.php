<?php 
require_once 'core/models.php'; 
require_once 'core/handleForms.php'; 

if (!isset($_SESSION['username'])) {
	header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>View User</title>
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
					<h1 class="page-title">User Profile</h1>
				</div>
				<div class="nav-links">
					<a class="btn btn-primary" href="index.php">Return to Home</a>
				</div>
			</div>

			<?php $getUserByID = getUserByID($pdo, $_GET['user_id']); ?>
			<div class="tech-card">
				<h3>Username: <?php echo htmlspecialchars($getUserByID['username']); ?></h3>
				<h3>Date Joined: <?php echo htmlspecialchars($getUserByID['date_added']); ?></h3>
			</div>

		</div>
	</div>
</body>
</html>
