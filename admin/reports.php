<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Reports & Analytics</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .stats-card{
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin: 10px;
        }
    </style>
</head>
<body>
    <?php

    //learn from w3schools.com

    session_start();

    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
            header("location: ../login.php");
        }else{
            $useremail=$_SESSION["user"];
        }

    }else{
        header("location: ../login.php");
    }
    

    //import database
    include("../connection.php");

    // Get statistics
    $total_patients = $database->query("SELECT COUNT(*) as count FROM patient")->fetch_assoc()['count'];
    $total_doctors = $database->query("SELECT COUNT(*) as count FROM doctor")->fetch_assoc()['count'];
    $total_appointments = $database->query("SELECT COUNT(*) as count FROM appointment")->fetch_assoc()['count'];
    $total_prescriptions = $database->query("SELECT COUNT(*) as count FROM prescriptions")->fetch_assoc()['count'];
    
    // Doctor workload
    $doctor_workload = $database->query("SELECT doctor.docname, COUNT(appointment.appoid) as appointment_count FROM doctor LEFT JOIN schedule ON doctor.docid=schedule.docid LEFT JOIN appointment ON schedule.scheduleid=appointment.scheduleid GROUP BY doctor.docid ORDER BY appointment_count DESC LIMIT 10");
    
    // Most prescribed medicines
    $top_medicines = $database->query("SELECT medicines.medicine_name, COUNT(prescription_medicines.id) as prescription_count FROM medicines INNER JOIN prescription_medicines ON medicines.medicine_id=prescription_medicines.medicine_id GROUP BY medicines.medicine_id ORDER BY prescription_count DESC LIMIT 10");
    
    // Patient visit frequency
    $visit_frequency = $database->query("SELECT patient.pname, COUNT(appointment.appoid) as visit_count FROM patient LEFT JOIN appointment ON patient.pid=appointment.pid GROUP BY patient.pid ORDER BY visit_count DESC LIMIT 10");
    
    // Common diagnoses
    $common_diagnoses = $database->query("SELECT diagnosis, COUNT(*) as count FROM prescriptions WHERE diagnosis IS NOT NULL AND diagnosis != '' GROUP BY diagnosis ORDER BY count DESC LIMIT 10");

    ?>
    <div class="container">
        <div class="menu">
        <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px" >
                                    <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title">Admin</p>
                                    <p class="profile-subtitle"><?php echo substr($useremail,0,22)  ?></p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="../logout.php" ><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                    </table>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-dashbord" >
                        <a href="index.php" class="non-style-link-menu "><div><p class="menu-text">Dashboard</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="doctors.php" class="non-style-link-menu"><div><p class="menu-text">Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-patient">
                        <a href="patient.php" class="non-style-link-menu"><div><p class="menu-text">Patients</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="appointment.php" class="non-style-link-menu"><div><p class="menu-text">Appointments</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appoinment menu-active menu-icon-appoinment-active">
                        <a href="reports.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Reports</p></a></div>
                    </td>
                </tr>
                
            </table>
        </div>
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%" >
                    <a href="reports.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
                        <p style="font-size: 23px;padding-left:12px;font-weight: 600;">Reports & Analytics</p>
                                           
                    </td>
                    <td width="15%">
                        <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">
                            Today's Date
                        </p>
                        <p class="heading-sub12" style="padding: 0;margin: 0;">
                            <?php 

                        date_default_timezone_set('Asia/Kolkata');

                        $today = date('Y-m-d');
                        echo $today;

                        ?>
                        </p>
                    </td>
                    <td width="10%">
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
                    </td>

                </tr>
               
                <tr>
                    <td colspan="4" style="padding-top:30px;">
                        <center>
                        <div style="display: flex;flex-wrap: wrap;justify-content: center;">
                            <div class="stats-card" style="width: 200px;">
                                <h2 style="color: #4CAF50;margin: 0;"><?php echo $total_patients; ?></h2>
                                <p style="margin: 5px 0;">Total Patients</p>
                            </div>
                            <div class="stats-card" style="width: 200px;">
                                <h2 style="color: #2196F3;margin: 0;"><?php echo $total_doctors; ?></h2>
                                <p style="margin: 5px 0;">Total Doctors</p>
                            </div>
                            <div class="stats-card" style="width: 200px;">
                                <h2 style="color: #FF9800;margin: 0;"><?php echo $total_appointments; ?></h2>
                                <p style="margin: 5px 0;">Total Appointments</p>
                            </div>
                            <div class="stats-card" style="width: 200px;">
                                <h2 style="color: #9C27B0;margin: 0;"><?php echo $total_prescriptions; ?></h2>
                                <p style="margin: 5px 0;">Total Prescriptions</p>
                            </div>
                        </div>
                        </center>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="4" style="padding-top:30px;">
                        <table width="100%" border="0">
                            <tr>
                                <td width="50%" style="padding: 10px;vertical-align: top;">
                                    <div class="stats-card">
                                        <h3 style="margin-top: 0;">Doctor Workload (Top 10)</h3>
                                        <table width="100%" class="sub-table" border="0">
                                            <tr style="background-color: #f0f0f0;">
                                                <th>Doctor Name</th>
                                                <th>Appointments</th>
                                            </tr>
                                            <?php
                                            while($row = $doctor_workload->fetch_assoc()){
                                                echo '<tr>
                                                    <td>'.$row['docname'].'</td>
                                                    <td style="text-align: center;">'.$row['appointment_count'].'</td>
                                                </tr>';
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </td>
                                <td width="50%" style="padding: 10px;vertical-align: top;">
                                    <div class="stats-card">
                                        <h3 style="margin-top: 0;">Most Prescribed Medicines (Top 10)</h3>
                                        <table width="100%" class="sub-table" border="0">
                                            <tr style="background-color: #f0f0f0;">
                                                <th>Medicine</th>
                                                <th>Prescriptions</th>
                                            </tr>
                                            <?php
                                            while($row = $top_medicines->fetch_assoc()){
                                                echo '<tr>
                                                    <td>'.$row['medicine_name'].'</td>
                                                    <td style="text-align: center;">'.$row['prescription_count'].'</td>
                                                </tr>';
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td width="50%" style="padding: 10px;vertical-align: top;">
                                    <div class="stats-card">
                                        <h3 style="margin-top: 0;">Patient Visit Frequency (Top 10)</h3>
                                        <table width="100%" class="sub-table" border="0">
                                            <tr style="background-color: #f0f0f0;">
                                                <th>Patient Name</th>
                                                <th>Visits</th>
                                            </tr>
                                            <?php
                                            while($row = $visit_frequency->fetch_assoc()){
                                                echo '<tr>
                                                    <td>'.$row['pname'].'</td>
                                                    <td style="text-align: center;">'.$row['visit_count'].'</td>
                                                </tr>';
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </td>
                                <td width="50%" style="padding: 10px;vertical-align: top;">
                                    <div class="stats-card">
                                        <h3 style="margin-top: 0;">Common Diagnoses (Top 10)</h3>
                                        <table width="100%" class="sub-table" border="0">
                                            <tr style="background-color: #f0f0f0;">
                                                <th>Diagnosis</th>
                                                <th>Count</th>
                                            </tr>
                                            <?php
                                            while($row = $common_diagnoses->fetch_assoc()){
                                                echo '<tr>
                                                    <td>'.substr($row['diagnosis'],0,40).'</td>
                                                    <td style="text-align: center;">'.$row['count'].'</td>
                                                </tr>';
                                            }
                                            ?>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                       
                        
                        
            </table>
        </div>
    </div>

</body>
</html>

