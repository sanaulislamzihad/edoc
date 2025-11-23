<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/login.css">
        
    <title>Login</title>

    
    
</head>
<body>
    <?php

    //learn from w3schools.com
    //Unset all the server side variables

    session_start();

    $_SESSION["user"]="";
    $_SESSION["usertype"]="";
    
    // Set the new timezone
    date_default_timezone_set('Asia/Kolkata');
    $date = date('Y-m-d');

    $_SESSION["date"]=$date;
    

    //import database
    include("connection.php");
    include("includes/auth-helper.php");

    



    if($_POST){

        $email=$_POST['useremail'];
        $password=$_POST['userpassword'];
        
        $error='<label for="promter" class="form-label"></label>';

        $result= $database->query("select * from webuser where email='$email'");
        if($result->num_rows==1){
            $utype=$result->fetch_assoc()['usertype'];
            if ($utype=='p'){
                //TODO
                $checker = $database->query("select * from patient where pemail='$email'");
                if ($checker->num_rows==1){
                    $userdata = $checker->fetch_assoc();
                    $stored_password = $userdata['ppassword'];
                    
                    // Check if password is hashed or plain text (for migration)
                    $password_valid = false;
                    if (password_verify($password, $stored_password)) {
                        // Password is hashed and matches
                        $password_valid = true;
                    } elseif ($stored_password == $password) {
                        // Plain text password (old system) - update to hash
                        $password_valid = true;
                        $hashed = hashPassword($password);
                        $database->query("update patient set ppassword='$hashed' where pemail='$email'");
                    }
                    
                    if ($password_valid){
                        //   Patient dashbord
                        $_SESSION['user']=$email;
                        $_SESSION['usertype']='p';
                        
                        header('location: patient/index.php');
                    } else {
                        $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
                    }

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
                }

            }elseif($utype=='a'){
                //TODO
                $checker = $database->query("select * from admin where aemail='$email'");
                if ($checker->num_rows==1){
                    $userdata = $checker->fetch_assoc();
                    $stored_password = $userdata['apassword'];
                    
                    // Check if password is hashed or plain text (for migration)
                    $password_valid = false;
                    if (password_verify($password, $stored_password)) {
                        $password_valid = true;
                    } elseif ($stored_password == $password) {
                        $password_valid = true;
                        $hashed = hashPassword($password);
                        $database->query("update admin set apassword='$hashed' where aemail='$email'");
                    }
                    
                    if ($password_valid){
                        //   Admin dashbord
                        $_SESSION['user']=$email;
                        $_SESSION['usertype']='a';
                        
                        header('location: admin/index.php');
                    } else {
                        $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
                    }

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
                }


            }elseif($utype=='d'){
                //TODO
                $checker = $database->query("select * from doctor where docemail='$email'");
                if ($checker->num_rows==1){
                    $userdata = $checker->fetch_assoc();
                    $stored_password = $userdata['docpassword'];
                    
                    // Check if password is hashed or plain text (for migration)
                    $password_valid = false;
                    if (password_verify($password, $stored_password)) {
                        $password_valid = true;
                    } elseif ($stored_password == $password) {
                        $password_valid = true;
                        $hashed = hashPassword($password);
                        $database->query("update doctor set docpassword='$hashed' where docemail='$email'");
                    }
                    
                    if ($password_valid){
                        //   doctor dashbord
                        $_SESSION['user']=$email;
                        $_SESSION['usertype']='d';
                        header('location: doctor/index.php');
                    } else {
                        $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
                    }

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
                }

            }
            
        }else{
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">We cant found any acount for this email.</label>';
        }






        
    }else{
        $error='<label for="promter" class="form-label">&nbsp;</label>';
    }

    ?>





    <center>
    <div class="container">
        <table border="0" style="margin: 0;padding: 0;width: 60%;">
            <tr>
                <td>
                    <p class="header-text">Welcome Back!</p>
                </td>
            </tr>
        <div class="form-body">
            <tr>
                <td>
                    <p class="sub-text">Login with your details to continue</p>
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
                <td class="label-td">
                    <label for="userpassword" class="form-label">Password: </label>
                </td>
            </tr>

            <tr>
                <td class="label-td">
                    <input type="Password" name="userpassword" class="input-text" placeholder="Password" required>
                </td>
            </tr>


            <tr>
                <td><br>
                <?php echo $error ?>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="submit" value="Login" class="login-btn btn-primary btn">
                </td>
            </tr>
        </div>
            <tr>
                <td>
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Don't have an account&#63; </label>
                    <a href="signup.php" class="hover-link1 non-style-link">Sign Up</a>
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Forgot password&#63; </label>
                    <a href="forgot-password.php" class="hover-link1 non-style-link">Reset Password</a>
                    <br><br><br>
                </td>
            </tr>
                        
                        
    
                        
                    </form>
        </table>

    </div>
</center>
</body>
</html>
