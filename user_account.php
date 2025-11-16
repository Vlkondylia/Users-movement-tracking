<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: index.php");
    exit;
}
?>

<!DOCTYPE HTML>

<html>
<head>
    <title>Left Sidebar - Arcana by HTML5 UP</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <script src="./uploadfile/app.js" type="e18d27c475c585cdd273cee7-text/javascript"></script>
    <script src="/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="e18d27c475c585cdd273cee7-|49" defer=""></script></body>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> <! this is for the location script >

</head>

<body class="is-preload">
    <!-- Header -->
    <div id="header">
        <nav id="nav">
            <ul>
                <li><a href="welcome.php">Home</a></li>
                <li ><a href="create_plan.php">Create Plan</a></li>
                <li><a href="uploadfile.php">Upload file</a></li>
                <li ><a href="visualization.php">Visualization</a></li>
                <li><a href="data_analysis.php">Data Analysis</a></li>
                <li  class="current"><a href="user_account.php">User Account</a></li>
                <li ><a href="logout.php" style="color:red;">Sign Out</a></li>
                <img src="images/floor_icon.jpg" style="float:right;height:70px;width:70px;">
            </ul>
        </nav>
    </div>

    <div class="container">
        <h4> Hi <?php echo htmlspecialchars($_SESSION["username"]); ?>. Welcome to user acccount settings.</h4>
    
         <div class="mylistbutton">
        <a href="password_reset.php" class="btn">Reset Your Password</a>
        <a href="change_email.php" class="btn">Change Email</a>
        <a href="change_username.php" class="btn">Change Username</a>
        </div>
    </div>


    <footer style="background-color: #ded9d9ff;text-align: center; padding: 150px 10px; font-size: 0.9em; color: #777;margin-top: 50px;margin-bottom: 0;">
        <p>© Untitled. All rights reserved &nbsp;&nbsp; | &nbsp;&nbsp; Design: HTML5 UP</p>
    </footer>



</body>
</html>
