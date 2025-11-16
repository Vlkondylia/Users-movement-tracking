<?php
session_start();
require_once "config.php";
$email_err = "";
$email ="";
$new_email ="";
$id=$_SESSION["id"];


if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty(trim($_POST["new_email"]))){
        $email_err= "Please enter an email.";
    } 
    else{
        $new_email = trim($_POST["new_email"]);
        if(!filter_var($new_email, FILTER_VALIDATE_EMAIL)){
            $email_err = "Invalid email format";
        }
        else{
            $sql = "SELECT id FROM users WHERE email = ?";
            $stmt = mysqli_prepare($link, $sql);
            mysqli_stmt_bind_param($stmt, "s", $new_email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            if(mysqli_stmt_num_rows($stmt) == 1){
                $email_err = "This email is already taken.";
            }
            //mysqli_stmt_close($stmt);
            else{
                
                $sql = "UPDATE users SET email = ? WHERE id = ? ";
                if(!$stmt = mysqli_prepare($link, $sql)){

                    echo "Something went wrong. Please try again later.";
                    exit();
                }
                else{
                    mysqli_stmt_bind_param($stmt, "si", $new_email, $id);
                    if(mysqli_stmt_execute($stmt)){
                        // Redirect to login page
                         header("location: index.php");
                    } else{
 
                        $email_err= "Something went wrong. Please try again later.";
                    }
                    
                mysqli_stmt_close($stmt);

}

            }
        }
    }
}



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--===============================================================================================-->
    <link rel="icon" type="image/png" href="login/images/icons/favicon.ico"/>
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/bootstrap/css/bootstrap.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/fonts/iconic/css/material-design-iconic-font.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/animate/animate.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/css-hamburgers/hamburgers.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/animsition/css/animsition.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/select2/select2.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/vendor/daterangepicker/daterangepicker.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="login/css/util.css">
    <link rel="stylesheet" type="text/css" href="login/css/main.css">
    <!--===============================================================================================-->
</head>
<body>
<div class="limiter">
    <div class="container-login100" style="background-image: url('login/images/bg-01.jpg');">
        <div class="wrap-login100 p-l-55 p-r-55 p-t-65 p-b-54">
            <form class="login100-form validate-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

                <span class="login100-form-title p-b-49">Reset Password</span>

                <div class="wrap-input100 validate-input m-b-23" data-validate = "email is reguired"  >
                    <span class="label-input100">Email</span>
                    <input class="input100" type="text" name="new_email" value="<?php echo $new_email; ?>" placeholder="Type your email">
                    <span class="focus-input100" data-symbol="&#x2709;"></span>
                    <span class="help-block"><?php echo $email_err; ?></span>
                </div>



                <div class="container-login100-form-btn">
                    <div class="wrap-login100-form-btn">
                        <div class="login100-form-bgbtn"></div>
                        <button class="login100-form-btn" type="submit" value="Submit">
                            Submit
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>    
</body>
</html>