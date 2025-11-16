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
<div id="page-wrapper">

    <!-- Header -->
    <div id="header">
    <nav id="nav">
        <ul>
            <li><a href="welcome.php">Home</a></li>
            <li ><a href="create_plan.php">Create Plan</a></li>
            <li class="current"><a href="uploadfile.php">Upload file</a></li>
            <li ><a href="visualization.php">Visualization</a></li>
            <li><a href="data_analysis.php">Data Analysis</a></li>
            <li><a href="user_account.php">User Account</a></li>
            <li ><a href="logout.php" style="color:red;">Sign Out</a></li>
            <img src="images/floor_icon.jpg" style="float:right;height:70px;width:70px;">
        </ul>
    </nav>
</div>

    <!-- Main -->
    <section class="wrapper style1">

      

        <div class="container">
             <p style="text-aligin:center;"> Upload the file with the incoming users</p>

            <input type="file" id="files" name="files[]" multiple />
            <output id="list"></output>
            <p id="demo"></p>
            <p id="demo1"></p>
            <button id="btnSave">save config</button>

            <!-- Footer -->
            <div id="footer">
                <div class="container">
                    <!-- Copyright -->
                    <div class="copyright">
                        <ul class="menu">
                            <li>&copy; Untitled. All rights reserved</li>
                        </ul>
                    </div>

                </div>



            </div>

        </div>

        <!-- Scripts -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/jquery.dropotron.min.js"></script>
        <script src="assets/js/main.js"></script>
        <script src="uploadfile/upload.js"></script>

</body>
</html>