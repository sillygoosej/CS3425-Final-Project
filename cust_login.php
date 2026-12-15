<!DOCTYPE html>
<html>
    <head>
    <title>Online Store - Customer Login</title>
    </head>
    <body>
        <h2>Customer Login</h2>
        <?php
        require "dbLogin.php";
        session_start();
        ?>
        <?php
        echo "<form action = 'cust_login.php' method = 'POST'>";
        echo "<input type='submit' name ='return_main1' value='Return to main page'>";
        echo "</form><br>";  
          
        if ( isset($_POST["login"]) ) {
            echo "<form action='cust_login.php' method='POST'>";
            echo "username: ";
            echo "<input type='text' name='username'><br>";
            echo "password: ";
            echo "<input type='password' name='pwd'><br>";
            echo "<input type='submit' name ='login2' value='login'>";
            echo "</form>";
        }

        if (isset($_POST["login2"])) {
            if (authenticateCust($_POST["username"], $_POST["pwd"]) == 1) {
                $_SESSION["username"]=$_POST["username"];
                $_SESSION["uid"]=get_cust_id($_POST["username"], $_POST["pwd"]);
                header("LOCATION:cust_main.php");
                return;
            }
            else {
                echo '<p style="color:red">incorrect username and password</p>';
            }
        }

        if (isset($_POST["logout"])) {
        session_destroy();
        header("LOCATION:cust_main.php");
        }

        if (isset($_POST["register"])) {
            echo "<form action='cust_login.php' method='POST'>";
            echo "username: ";
            echo "<input type='text' name='username'><br>";
            echo "password: ";
            echo "<input type='password' name='pwd'><br>";
            echo "First Name: ";
            echo "<input type='text' name='first_name'><br>";
            echo "Last Name: : ";
            echo "<input type='text' name='last_name'><br>";
            echo "email: ";
            echo "<input type='text' name='email'><br>";
            echo "Shipping Address: ";
            echo "<input type='text' name='address'><br>";
            echo "<input type='submit' name ='register2' value='Register'>";
            echo "<input type='submit' name ='cancel' value='Cancel'>";
            echo "</form>";
        }
        if (isset($_POST["register2"])) {
            if (registerCheck($_POST["username"]) == 0) {
                register($_POST["username"], $_POST["pwd"], $_POST["first_name"], $_POST["last_name"], $_POST["email"], $_POST["address"]);
                echo '<p>Successful Signup</p>';
            }
            else if (registerCheck($_POST["username"]) > 0) {
                echo '<p>Username Taken. Please try a new username.</p>'; 
            }
            else {
                echo '<p>Signup Failed.</p>'; 
            }
           
        }

        if (isset($_POST["updatePassword"])) {
            if (passwordCheck($_SESSION["username"], $_POST["old_password"]) == 1) {
                passwordUpdate($_SESSION["username"], $_POST["old_password"], $_POST["new_password"]);
                echo '<p>Password Changed.</p>';

            }
            else {
                echo '<p>Change failed.</p>'; 
            } 
        }

        if ((isset($_POST["cancel"]))) {
            header("LOCATION:cust_main.php");
        } 
        if (isset($_POST["return_main1"]) or isset($_POST["return_main2"])) {
            header("LOCATION:cust_main.php");
        } 

        ?>
    </body>
</html>