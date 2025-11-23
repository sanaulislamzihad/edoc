<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/login.css">
        
    <title>Forgot Password</title>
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

    if($_POST){
        $email=$_POST['useremail'];
        
        // Check if email exists
        $result= $database->query("select * from webuser where email='$email'");
        if($result->num_rows==1){
            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store token
            $database->query("INSERT INTO password_reset_tokens (email, token, expires_at) VALUES ('$email', '$token', '$expires') ON DUPLICATE KEY UPDATE token='$token', expires_at='$expires', used=0");
            
            // In real application, send email with reset link
            // For now, show token (remove in production)
            $error='<label for="promter" class="form-label" style="color:rgb(0, 200, 0);text-align:center;">Reset link sent! Check your email. (Token: '.$token.' - Remove this in production)</label>';
        }else{
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Email not found in our system.</label>';
        }
    }

    ?>

    <center>
    <div class="container">
        <table border="0" style="margin: 0;padding: 0;width: 60%;">
            <tr>
                <td>
                    <p class="header-text">Forgot Password?</p>
                </td>
            </tr>
        <div class="form-body">
            <tr>
                <td>
                    <p class="sub-text">Enter your email to reset password</p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" >
                <td class="label-td">
                    <label for="useremail" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="email" name="useremail" class="input-text" placeholder="Email Address" required>
                </td>
            </tr>

            <tr>
                <td><br>
                <?php echo $error ?>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="submit" value="Send Reset Link" class="login-btn btn-primary btn">
                </td>
            </tr>
        </div>
            <tr>
                <td>
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Remember your password&#63; </label>
                    <a href="login.php" class="hover-link1 non-style-link">Login</a>
                    <br><br><br>
                </td>
            </tr>
                        
                    </form>
        </table>

    </div>
</center>
</body>
</html>

