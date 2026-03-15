<html>
<head>
    <title>Add Member Data</title>
    <style type='text/css'>
        .success-pop {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 1.2rem 2rem;
            background: #e8f6ef;
            border: 2px solid #2ecc71;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.2);
            animation: popIn 0.4s ease-out;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.2em;
        }

        .success-pop::before {
            content: "✓";
            color: #2ecc71;
            font-size: 1.8em;
            font-weight: bold;
        }

        @keyframes popIn {
            0% { opacity: 0; transform: translate(-50%, -60%); }
            100% { opacity: 1; transform: translate(-50%, -50%); }
        }

        .success-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.2);
            z-index: 999;
        }
    </style>
</head>
<body>
<?php
include_once("config.php");
include("index.html");

if(isset($_POST['Submit'])) {    
    $mcd = mysqli_real_escape_string($mysqli, $_POST['t1']);
    $mnam = mysqli_real_escape_string($mysqli, $_POST['t2']);
    $mdob = mysqli_real_escape_string($mysqli, $_POST['t3']);
    $mage = mysqli_real_escape_string($mysqli, $_POST['t4']);
    $mpkg = mysqli_real_escape_string($mysqli, $_POST['t5']);
    $mmobn = mysqli_real_escape_string($mysqli, $_POST['t6']);
    
    $result = mysqli_query($mysqli, "INSERT INTO member(memcode,name,dob,age,package,mobno) VALUES('$mcd','$mnam','$mdob','$mage','$mpkg','$mmobn')");
    
    echo '
    <div class="success-backdrop"></div>
    <div class="success-pop">
        <span>Member data added successfully!</span>
    </div>';
}
?>
</body>
</html>