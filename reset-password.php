<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/login.css">
        
    <title>Reset Password</title>
</head>
<body>
    <?php

    //learn from w3schools.com

    session_start();
    
    // Set the new timezone
    date_default_timezone_set('Asia/Kolkata');

    //import database
    include("connection.php");
    include("includes/auth-helper.php");

    $error='<label for="promter" class="form-label"></label>';
    $token = $_GET['token'] ?? '';

    if($_POST && $token){
        $newpassword=$_POST['newpassword'];
        $cpassword=$_POST['cpassword'];
        
        if($newpassword == $cpassword){
            // Verify token
            $result = $database->query("SELECT * FROM password_reset_tokens WHERE token='$token' AND used=0 AND expires_at > NOW()");
            if($result->num_rows==1){
                $token_data = $result->fetch_assoc();
                $email = $token_data['email'];
                
                // Get user type
                $user_result = $database->query("SELECT * FROM webuser WHERE email='$email'");
                if($user_result->num_rows==1){
                    $usertype = $user_result->fetch_assoc()['usertype'];
                    $hashed = hashPassword($newpassword);
                    
                    // Update password based on user type
                    if($usertype == 'p'){
                        $database->query("UPDATE patient SET ppassword='$hashed' WHERE pemail='$email'");
                    } elseif($usertype == 'd'){
                        $database->query("UPDATE doctor SET docpassword='$hashed' WHERE docemail='$email'");
                    } elseif($usertype == 'a'){
                        $database->query("UPDATE admin SET apassword='$hashed' WHERE aemail='$email'");
                    }
                    
                    // Mark token as used
                    $database->query("UPDATE password_reset_tokens SET used=1 WHERE token='$token'");
                    
                    $error='<label for="promter" class="form-label" style="color:rgb(0, 200, 0);text-align:center;">Password reset successful! <a href="login.php">Login now</a></label>';
                }
            } else {
                $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Invalid or expired reset token.</label>';
            }
        } else {
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Passwords do not match!</label>';
        }
    }

    if(!$token){
        $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Invalid reset link.</label>';
    }

    ?>

    <center>
    <div class="container">
        <table border="0" style="margin: 0;padding: 0;width: 60%;">
            <tr>
                <td>
                    <p class="header-text">Reset Password</p>
                </td>
            </tr>
        <div class="form-body">
            <tr>
                <td>
                    <p class="sub-text">Enter your new password</p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" >
                <td class="label-td">
                    <label for="newpassword" class="form-label">New Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="password" name="newpassword" class="input-text" placeholder="New Password" required>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <label for="cpassword" class="form-label">Confirm Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="password" name="cpassword" class="input-text" placeholder="Confirm Password" required>
                </td>
            </tr>

            <tr>
                <td><br>
                <?php echo $error ?>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="submit" value="Reset Password" class="login-btn btn-primary btn">
                </td>
            </tr>
        </div>
            <tr>
                <td>
                    <br>
                    <a href="login.php" class="hover-link1 non-style-link">Back to Login</a>
                    <br><br><br>
                </td>
            </tr>
                        
                    </form>
        </table>

    </div>
</center>
</body>
</html>

