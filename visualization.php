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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Visualization</title>
    
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>

<body style="background:#f2eee5;margin:0;padding:0;">
    <div id="header">
    <nav id="nav">
        <ul>
            <li><a href="welcome.php">Home</a></li>
            <li ><a href="create_plan.php">Create Plan</a></li>
            <li><a href="uploadfile.php">Upload file</a></li>
            <li class="current"><a href="visualization.php">Visualization</a></li>
            <li><a href="data_analysis.php">Data Analysis</a></li>
            <li><a href="user_account.php">User Account</a></li>
            <li ><a href="logout.php" style="color:red;">Sign Out</a></li>
            <img src="images/floor_icon.jpg" style="float:right;height:70px;width:70px;">
        </ul>
    </nav>
</div>

<svg id="mainSVG"  class="dropZone"  viewbox = "0 0 1100 700"  preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg"  style="z-index:2;margin:0;padding:0;width:100vw;height:100vh;position:absolute;top: 95px;;left:0;right:0;bottom:0">
    <defs>
    <pattern id="initialGrid" width="60" height="60" patternUnits="userSpaceOnUse">
        <path d="M 60 0 L 0 0 0 60" fill="none" stroke="#777" stroke-wisdth="0.25"/>
    </pattern>
    <pattern id="grid" width="180" height="180" patternUnits="userSpaceOnUse">
        <rect width="180" height="180" fill="url(#initialGrid)"/>
        <path d="M 200 10 L 200 0 L 190 0 M 0 10 L 0 0 L 10 0 M 0 190 L 0 200 L 10 200 M 190 200 L 200 200 L 200 190" fill="none" stroke="#999" stroke-width="0.8"/>
    </pattern> 
    </defs>

    <g id="boxgrid"><rect  width="8000" height="5000" x="-3500" y="-2000" fill="url(#grid)" /></g>
    <g id="boxpath"></g>
    <g id="boxSurface"></g>
    <g id="boxRoom"></g>
    <g id="boxwall"></g>
    <g id="boxcarpentry"></g>
    <g id="boxbind"></g>
    <g id="boxArea"></g>
    <g id="boxRib"></g>
    
    <g id="boxDebug"></g>
    <g id="boxAccessPoint"></g>
</svg>


</body>


</html>