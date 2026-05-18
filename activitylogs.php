<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['username'])) {
	header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Activity Logs</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<div class="container-outer" style="padding: 30px;">
		<div class="container-inner wide" style="background-color: rgba(255, 255, 255, 0.95);">
			<div class="nav-bar">
				<div>
					<h1 class="page-title">Activity Logs</h1>
				</div>
				<div class="nav-links">
					<a class="btn btn-primary" href="index.php">Return to Dashboard</a>
				</div>
			</div>

			<div class="section-header">
				<h3>All Actions</h3>
			</div>

            <table style="width:100%; text-align: left; border-collapse: collapse; margin-top: 20px;">
                <thead>
                    <tr style="border-bottom: 2px solid #ccc;">
                        <th>Log ID</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $logs = getAllLogs($pdo); ?>
                    <?php foreach ($logs as $log) { ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td><?php echo htmlspecialchars($log['log_id']); ?></td>
                            <td><?php echo htmlspecialchars($log['username']); ?></td>
                            <td><?php echo htmlspecialchars($log['action_made']); ?></td>
                            <td><?php echo htmlspecialchars($log['details']); ?></td>
                            <td><?php echo htmlspecialchars($log['date_added']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
		</div>
	</div>
</body>
</html>
