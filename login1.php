<?php
    session_start();

    include("db.php");

    if($_SERVER['REQUEST_METHOD'] == "POST")
    {
        $gmail = $_POST['mail'];
        $password= $_POST['pass'];

        if(!empty($gmail) && !empty($password) && !is_numeric($gmail))
        {
            $query ="select * from user_register where email = '$gmail' limit 1";
            $result = mysqli_query($con, $query);

            if($result)
            {
                if($result && mysqli_num_rows($result) > 0)
                {
                    $user_deta = mysqli_fetch_assoc($result);

                    if($user_deta['pass'] == $password)
                    {
                        header("location: user home page.php");
                        die;
                    }
                }
            }
            echo "<script type='text/javascript'> alert('sucessfully submited')</script>";
        }
        else{
            echo "<script type='text/javascript'> alert('Succesfully submited ')</script>";
        }
        
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="vivewport" content="width-device-width,intial-scale-1">
        <title>Form Login and Register</title>
        <link rel="stylesheet" href="signup.css">

    </head>
    <body>
        <div class="login">
            <h1>Login</h1>
           
            <form action="user home page.php" method="POST">
                <label>Email</label>
                <input type="mail" name="mail" required>
                <label>Password</label>
                <input type="password" name="pass" required>
                <input type="submit" name="" value="Submit">
            </form>
            <p>Not have an account?<a href="user home page.php">Sign Up here</a></p>
    </body>