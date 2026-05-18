<?php
require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_SESSION['username'])) {
	header("Location: login.php");
    exit();
}

$searchResults = [];
if (isset($_GET['query'])) {
    $searchQuery = $_GET['query'];
    $searchResults = searchRecords($pdo, $searchQuery);
    logActivity($pdo, $_SESSION['username'], 'READ', "Searched for: $searchQuery");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Search Results</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
	<div class="container-outer" style="padding: 30px;">
		<div class="container-inner wide" style="background-color: rgba(255, 255, 255, 0.95);">
			<div class="nav-bar">
				<div>
					<h1 class="page-title">Search Results</h1>
				</div>
				<div class="nav-links">
					<a class="btn btn-primary" href="index.php">Return to Dashboard</a>
				</div>
			</div>

			<div class="section-header">
				<h3>Search Results for "<?php echo isset($_GET['query']) ? htmlspecialchars($_GET['query']) : ''; ?>"</h3>
			</div>

            <?php if (empty($searchResults)) { ?>
                <p>No results found.</p>
            <?php } else { ?>
                <table>
                    <thead>
                        <tr style="border-bottom: 2px solid #ccc;">
                            <th>Technician Username</th>
                            <th>Technician Name</th>
                            <th>Specialization</th>
                            <th>Device Name (Job)</th>
                            <th>Status (Job)</th>
                            <th>Issue (Job)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($searchResults as $row) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                                <td><?php echo htmlspecialchars($row['device_name'] ? $row['device_name'] : 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($row['status'] ? $row['status'] : 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($row['issue_description'] ? $row['issue_description'] : 'N/A'); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
		</div>
	</div>
</body>
</html>
