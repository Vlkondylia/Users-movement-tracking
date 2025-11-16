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
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Analyze</title>
    <link rel="stylesheet" href="libraries/bootstrap.min.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" /><!--icon library-->
    <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.3/themes/hot-sneaks/jquery-ui.css" />
    <script src="http://code.jquery.com/jquery-2.1.3.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="libraries/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>

<body style="background:#f2eee5;margin:0;padding:0;">

<div id="header">
    <nav id="nav">
        <ul>
            <li><a href="welcome.php">Home</a></li>
            <li class="current"><a href="create_plan.php">Create Plan</a></li>
            <li><a href="uploadfile.php">Upload file</a></li>
            <li ><a href="visualization.php">Visualization</a></li>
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
      
<div id="toolBox" class="leftPanel" style="display:none;z-index: 2;background-color: #a59a9a;position:absolute;top:95px;left:0px;bottom:0px;width:180px;">
    <div style="text-align:left;">
    <div id="areaValue" style="font-size: 18px;margin: 15px 5px 15px 5px;">
        <i class="fas fa-vector-square"></i> Area: 
    </div>
    <ul style="list-style-type:none;">
        <li>
            <button type="button" id="select" class="btn btn-outline-dark fbtn" style="margin-top:15px;margin-bottom: 40px;"  title="Insert in select mode" data-toggle="tooltip" data-placement="right">SELECT &nbsp<i class="fas fa-hand-pointer"></i></button>
        </li>
        <li>
            <button type="button" id="wall" class="btn btn-outline-dark fbtn"  style="margin-top:0px;" title="Make walls" data-toggle="tooltip" data-placement="right">WALL &nbsp&nbsp <i class="fas fa-ruler-combined"></i></button></td>                 
        </li>
        <li>
            <button type="button" id="partition" class="btn btn-outline-dark fbtn" style="margin-top:0px" title="Make partitions wall" data-toggle="tooltip" data-placement="right">ROOMS &nbsp<i class="fas fa-pencil-alt"></i></button> 
        </li>
        <li>
            <button type="button" id="node" class="btn btn-outline-dark fbtn"style="margin-top:0px"  title="Make node" data-toggle="tooltip" data-placement="right">NODE &nbsp <i class="fas fa-cut"></i></button>
        </li>
        <div id="door_list"  class="list-unstyled sub_list" style="text-align:center;:2px 2px 3px #ccc;display:none;background:#fff;border-radius: 0 5px 5px 0; padding:10px;position:absolute;left:180px;width:100px">
            <button class="btn fully door" id="simple" title="Interior door" data-toggle="tooltip" data-placement="right">Simple</button>
            <button class="btn fully door" id="pocket" title="Entrance door" data-toggle="tooltip" data-placement="right">Pocket</button>
            <button class="btn fully door" id="aperture" title="Exit door" data-toggle="tooltip" data-placement="right">Aperture</button>
        </div>
        <li>
            <button type="button" id="door" class="btn btn-outline-dark fbtn" style="margin-top:20px"  onclick="$('.sub_list').hide();$('#door_list').toggle(200)";>DOORS &nbsp <i class="fas fa-door-open"></i></button>
        </li>
        <div id="object_list" class="sub_list" style="box-shadow:2px 2px 3px #ccc;display:none;background:#fff;border-radius: 0 5px 5px 0; padding:10px;position:absolute;left:180px;width:140px">
            <p> Access Point </p>
            <button class="btn fully object" id="1" title="Access point in circle shape" data-toggle="tooltip" data-placement="right">circle AP1</button>
            <button class="btn fully object" id="2" title="Access point in rect shape" data-toggle="tooltip" data-placement="right">rect AP1</button>
            
        </div>
        <li>
            <button type="button" id="object_mode" class="btn btn-outline-dark fbtn" onclick="$('.sub_list').hide();$('#object_list').toggle(200);" style="margin-top:0px">OBJECTS</button>
        </li>
    </ul>
    </div>
    
</div>

<div id="zoomBox" style="position:absolute;z-index:100;bottom:10px;right:10px;text-align: center;background: transparent;">
    <div class="pull-left" style="margin-right: 10px;float:right;">
        <button class="btn btn-default zoom" title="zoom-in" data-toggle="tooltip" data-placement="left" style="box-shadow: 2px 2px 3px rgb(43, 42, 42);margin-left: auto;margin-right: auto;background-color: rgb(138, 135, 135);width:45px;height:45px" data-zoom="zoomin"><i class="fa fa-plus" aria-hidden="true"></i></button>
        <button class="btn btn-default zoom" title="zoom-out" data-toggle="tooltip" data-placement="left" style="box-shadow: 2px 2px 3px rgb(43, 42, 42);margin-left: auto;margin-right: auto;background-color: rgb(138, 135, 135);width:45px;height:45px" data-zoom="zoomout"><i class="fa fa-minus" aria-hidden="true"></i></button>
    </div>
</div>

    
<div class="rightPanel" id="editTools" style="position:absolute;right:0px;top:100px;z-index: 2;">
    <table style="margin-left: auto;margin-right: auto;">
        <tr>
            <td class="editBtn">
                <button type="button" title="New Project" id="new" class="btn btn-outline-info"  data-toggle="tooltip" data-placement="right"><i class="far fa-file"></i></button>
            </td>
        </tr>
        <tr>
            <td class="editBtn">
                <button type="button" id="open" class="btn btn-outline-info" title="Open Project" data-toggle="tooltip" data-placement="right"><i class="far fa-folder-open"></i></button>
            </td>
        </tr>
        <tr>
            <td class="editBtn">
                <button type="button" id="save" class="btn btn-outline-info" title="Save Project" data-toggle="tooltip" data-placement="right"><i class="far fa-save "></i></button>
            </td>
        </tr>
        <!--<tr>
            <td class="editBtn">
                <button type="button" id="wallTrash" class="btn btn-outline-info disabled" title="Cut Wall" data-toggle="tooltip" data-placement="right" ><i class="far fa-cut"></i></button>
            </td>
        </tr>-->
        <tr>
            <td class="editBtn">
                <button type="button" id="undo" class="btn btn-outline-info disabled" title="Undo" data-toggle="tooltip" data-placement="right"><i class="far fa-undo"></i></button>
            </td>
        </tr>
        <tr>
            <td class="editBtn">
                <button type="button" id="redo" class="btn btn-outline-info disabled"  title="Redo" data-toggle="tooltip" data-placement="right"><i class="far fa-redo "></i></button>
            </td>
        </tr>
    </table>
</div>

    
<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Welcome</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body">
            <div>
                
                <p>Do you prefer to select a plan below ?</p>
                </div>
                <div class="row">
                        <div class="boxMouseOver" style="margin:35px;background:url('images/newPlanEmpty.jpg')"><img src="images/newPlanEmpty.jpg" onclick="initHistory();$('#myModal').modal('toggle')"/></div>
                    
                <div class="boxMouseOver"  style="margin:35px;background:url('images/newPlanSquare.jpg')"><img src="images/newPlanSquare.jpg" onclick="initHistory('newSquare');$('#myModal').modal('toggle');"/></div>
                </div>
            
        </div>
    </div>
    </div>
</div> 

<div class="modal" id="confirmModal" style="display:none;z-index: 1050;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body" id="confirmMessage"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" id="confirmOk">Ok</button>
                <button type="button" class="btn btn-default" id="confirmCancel">Cancel</button>
            </div>
        </div>
    </div>
        


    </div>
    

    

</body>
<script src="libraries/jquery.mousewheel.min.js"></script>
<script src="js/init.js"></script>
<script src="js/function.js"></script>
<script src="js/editor.js"></script>
<script src="js/qSVG.js"></script>   
</html>
