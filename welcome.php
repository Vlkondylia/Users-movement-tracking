<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: index.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
</head>
<body class="is-preload">
    <div id="page-wrapper">

        <!-- Header -->
        <div id="header">

            <!-- Nav -->
            <nav id="nav">
                <ul>
                    <li class="current"><a href="welcome.php">Home</a></li>
                    <li><a href="create_plan.php">Create Plan</a></li>
                    <li><a href="uploadfile.php">Upload file</a></li>
                    <li ><a href="visualization.php">Visualization</a></li>
                    <li><a href="data_analysis.php">Data Analysis</a></li>
                    <li><a href="user_account.php">User Account</a></li>
                    <li ><a href="logout.php" style="color:red;">Sign Out</a></li>
                    <img src="images/floor_icon.jpg" style="float:right;height:75px;width:75px;">
                </ul>
            </nav>

        </div>

        <!-- Banner -->
        <div id="banner"  style="height:350px;">
            <header>
                <em>Σχεδιασμός εφαρμογής παρακολούθησης κινητού χρήστη σε κλειστό χώρο.</em>
                <a class="button" href="create_plan.php"> Let's Start</a>
            </header>
        </div>

        <!-- Highlights -->
        
        <div class="container" style="margin-top:15px;">
            <div class="row">
                <section class="col-4">
                    <div class="box highlight">
                        <img style ="border-radius: 50%;width:250px;height:250px;" src="images/kondylo.jpg" >
                        
                    </div>
                </section>
                <section class="col-4">
                    <div>
                    
                        <h3>Kondylo Vlachou</h3>
                        <p>Email: dit16020@uop.gr
                        <br>Peloponnese University Student</p>
                    </div>
                </section>
                
            </div>
        </div>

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


    <!-- Scripts -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/jquery.dropotron.min.js"></script>

    <script src="assets/js/util.js"></script>
    <script src="assets/js/main.js"></script>


</body>
</html>