<?php  
require_once 'core/dbConfig.php';
require_once 'core/models.php'; 
require_once 'core/handleForms.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container-outer">
        <div class="parallelogram" style="transform: translate(-75%, 0%);"></div>
        <div class="parallelogram" style="transform: translate(0%, 0%);"></div>
        <div class="parallelogram" style="transform: translate(75%, 0%);"></div>
        <div class="alert-container">
            <?php if (isset($_SESSION['message'])) { ?>
            <?php if (!empty($_SESSION['message'])): ?>
            <div class="banner-alert">
                <?php echo $_SESSION['message']; ?>
            </div>
            <?php endif; ?>
            <?php } unset($_SESSION['message']); ?>
        </div>
        <div class="container-inner">
            <div>
                <h1 style="margin: 0; justify-self: flex-start; padding-bottom: 10px;">Welcome to</h1>
            </div>
            <div>
                <h1 style="margin: 0; justify-self: flex-start; padding-bottom: 50px; font-family: 'novocentoswide-bold';">Kris' Electronics Repair Shop</h1>
            </div>
            <div>
                <h2 style="margin: 0;">Register here!</h2>
            </div>

            <form action="core/handleForms.php" method="POST">
			<div>
				<p>
					<label for="username">Username: </label>
					<input class="form-control" type="text" name="username" id="username">
				</p>
				<p>
					<label for="password">Password: </label>
					<input class="form-control" type="password" name="password" id="password">
				</p>
				<p>
					<label></label>
					<input class="submit-btn" type="submit" name="registerUserBtn" value="Register">
				</p>
			</div>
			</form>
        </div>
    
        <p class="text-white">Already have an account? You may login <a class="btn btn-primary" href="login.php">here</a></p>

    </div>
    
</body>
</html>