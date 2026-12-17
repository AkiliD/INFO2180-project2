
<?php
session_start();

header('Cache-Control: no-store');

if (empty($_SESSION['user_id'])) {
    header('Location: ./login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM</title>
    <link rel="stylesheet" href="./css/dashboard.css">
    <link rel="stylesheet" href="./css/contact.css">
</head>
<body>
    <header>
        <div id="header-content">
            <img src="./crm-icons/dolphin.png" class="icon">
            <h1>Dolphin CRM</h1>
        </div>
     </header>

    <div class="layout-container">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li>
                    <a href="./index.php">
                        <img src="./crm-icons/home.svg" alt="" height="16">
                        Home
                    </a>
                </li>

                <li>
                    <a href="./header.php" class="active">
                        <img src="./crm-icons/user-circle.svg" alt="" height="16">
                        New Contact
                    </a>
                </li>

                <?php if ($isAdmin): ?>
                    <li>
                        <a href="#" id="users-btn">
                            <img src="./crm-icons/users.svg" alt="" height="16">
                            Users
                        </a>
                    </li>
                <?php endif; ?>

                <li>
                    <a href="#" id="logout-btn">
                        <img src="./crm-icons/logout.svg" alt="" height="16">
                        Logout
                    </a>
                </li>
            </ul>
        </aside>

        <main class="main-content" id="app-view">
            <h2 class="contact-page-title">New Contact</h2>
        </main>
    </div>
</body>
</html>
