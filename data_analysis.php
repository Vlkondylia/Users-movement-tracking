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
<!--
	Arcana by HTML5 UP
	html5up.net | @ajlkn
	Free for personal and commercial use under the CCA 3.0 license (html5up.net/license)
-->
<html>
	<head>
		<title>Analytics</title>
		<meta charset="utf-8" />
		<link rel="stylesheet" href="assets/css/main.css" />
        <style>
            * {
                box-sizing: border-box;
            }

            /* Create three equal columns that floats next to each other */
            .column {
                float: left;
                width: 25%;
                padding: 10px;
                height: 30%; /* Should be removed. Only for demonstration */
                border-style: solid;
                display:table;

            }

            /* Clear floats after the columns */
            .row:after {
                content: "";
                display: table;
                clear: both;
                padding-left: 5px;
            }
            .users {

                padding-bottom: 5%;
                display: table;
            }

            /* Style the tab */
            .tab {
                overflow: hidden;
                background-color: #f1f1f1;
                width: 60%;
                padding-top: 20px;
margin-left: 38%            }

            /* Style the buttons inside the tab */
            .tab button {
                background-color: inherit;
                float: left;
                border: none;
                outline: none;
                cursor: pointer;
                padding:8px 9px;
                transition: 0.3s;
                font-size: 14px;
                color: black;
            }

            /* Change background color of buttons on hover */
            .tab button:hover {
                background-color: #ddd;
            }

            /* Create an active/current tablink class */
            .tab button.active {
                background-color: #ccc;
            }

            /* Style the tab content */
            .tabcontent {
                display: none;
                padding: 6px 12px;
                border: 1px solid #ccc;
                border-top: none;
            }


        </style>
        

    </head>
	<body class="is-preload">
		<div id="page-wrapper">

			<!-- Header -->
				<div id="header">

					<!-- Nav -->
						<nav id="nav">
							<ul>
                                <li><a href="welcome.php">Home</a></li>
                                <li><a href="create_plan.php">Create Plan</a></li>
                                <li><a href="uploadfile.php">Upload file</a></li>
                                <li ><a href="visualization.php">Visualization</a></li>
                                <li class="current"><a href="data_analysis.php">Data Analysis</a></li>
                                <li><a href="user_account.php">User Account</a></li>
                                <li ><a href="logout.php" style="color:red;">Sign Out</a></li>
                                <img src="images/floor_icon.jpg" style="float:right;height:75px;width:75px;">
							</ul>
						</nav>

				</div>

			<!-- Main -->
            <div class="tab">
                <button class="tablinks" onclick="openCity(event, 'General')" id="defaultOpen">General Informations</button>
                <button class="tablinks" onclick="openCity(event, 'Response')">Response Analysis</button>
                <button class="tablinks" onclick="openCity(event, 'Header')">Header Analysis</button>
                <button class="tablinks" onclick="openCity(event, 'Data')">Data Visualization</button>
            </div>
            <!--  General Informations start -->


           
            </script>
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/jquery.dropotron.min.js"></script>
			<script src="assets/js/main.js"></script>

	</body>
    

    <script src="admin/display-informations.js"></script>
</html>