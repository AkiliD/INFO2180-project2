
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
    <main>
        <aside>
            <section class="nav-links">
                <ul>
                    <li><a href="#"><img src="./crm-icons/home.svg" height="16px"> Home </a></li>
                    <li><a href="#"><img src="./crm-icons/user-circle.svg" height="16px"> New Contact </a></li>
                    <li><a href="#"><img src="./crm-icons/users.svg" height="16px"> Users </a></li>
                </ul>
            </section>
            <section class="nav-links logout">
                <ul>
                    <li><a href="#"><img src="./crm-icons/logout.svg" height="16px"> Logout </a></li>
                </ul>
            </section>
            
        </aside>
        <section id="app-area">
            <h2> APPLICATION AREA</h2>            
        </section>
    </main>    
</body>
</html>
