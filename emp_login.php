<!DOCTYPE html>
<html>
    <head>
    <title>Online Store - Employee Login</title>
    </head>
    <body>
        <h2>Employee Login</h2>
        <?php
        require "dbLogin.php";
        session_start();
        echo "<form action = 'emp_login.php' method = 'POST'>";
        echo "<input type='submit' name ='return_main1' value='Return to main page'>";
        echo "</form><br>";  

        if (isset($_POST["login"])) {
            echo "<form action = 'emp_login.php' method='POST'>";
            echo "username: ";
            echo "<input type='text' name='username'><br>";
            echo "password: ";
            echo "<input type='password'";
            echo "name='pwd'><br>";
            echo "<input type='submit' name ='login1' value='login'>";
            echo "</form>";
        }

        if ( isset($_POST["login1"]) ) {
            if (empPasswordCheck($_POST["username"], $_POST["pwd"]) == 1){
                $_SESSION["username"]=$_POST["username"];
                $_SESSION["uid"]=get_emp_id($_POST["username"], $_POST["pwd"]);
                echo "<p>First time employee logins must change password!</p>";
                echo "<form action = 'emp_login.php' method = 'POST'>";
                echo "<input type='submit' name ='changePassword' value='Change Password'>";
                return;
            }
            else if (authenticateEmp($_POST["username"], $_POST["pwd"]) == 1) {
                $_SESSION["username"]=$_POST["username"];
                $_SESSION["uid"]=get_emp_id($_POST["username"], $_POST["pwd"]);
                header("LOCATION:emp_main.php");
                return;
            }
            else {
            echo '<p style="color:red">incorrect username and password</p>';
            }
        }

        if ( isset($_POST["changePassword"]) ) {
            echo "<form action='emp_login.php' method='POST'>";
            echo "Enter old password: ";
            echo "<input type='password' name='old_password'><br>";
            echo "Enter new password: ";
            echo "<input type='password' name='new_password'><br>";
            echo "<input type='submit' name ='updatePassword' value='Update Password'>";
            echo "</form>";
        }

        if (isset($_POST["updatePassword"])) {
            if (empPasswordCheck($_SESSION["username"], $_POST["old_password"]) == 1) {
                passwordUpdateEmp($_SESSION["username"], $_POST["old_password"], $_POST["new_password"]);
                echo '<p>Password Changed.</p>';
                echo "<form action = 'emp_login.php' method = 'POST'>";
                echo "<input type='submit' name ='return_main1' value='Return to main page'>";
                echo "</form>";
            }
            else {
                echo '<p>Change failed.</p>'; 
                session_destroy();
                echo "<form action = 'emp_login.php' method = 'POST'>";
                echo "<input type='submit' name ='return_main2' value='Return to main page'>";
                echo "</form>";
            } 
        }

        if (isset($_POST["return_main1"]) or isset($_POST["return_main2"])) {
            header("LOCATION:emp_main.php");
        }

        ?>
    </body>
</html>