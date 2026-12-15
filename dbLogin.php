<?php
require "dbProject.php";
function authenticateCust($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);
        $statement = $dbh->prepare("SELECT count(*) FROM customer ".
            "where username = :username and password = :password");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row[0];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function authenticateEmp($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);
        $statement = $dbh->prepare("SELECT count(*) FROM employee ".
            "where username = :username and password = :password");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row[0];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function empPasswordCheck($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);
        $statement = $dbh->prepare("SELECT count(*) FROM employee ".
            "where username = :username and password = :password and changePassword = 'yes'");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row[0];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function passwordUpdateEmp($user, $old_passwd, $new_passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $old_passwd);
        $hashed2 = hash('sha256', $new_passwd);
        $statement = $dbh->prepare("UPDATE employee set password = :passwd".
            " where username = :username and password = :oldPasswd");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":passwd", $hashed2);
        $statement->bindParam(":oldPasswd", $hashed);
        $result = $statement->execute();
        $statement = $dbh->prepare("UPDATE employee set changePassword = 'no'".
            " where username = :username and password = :passwd");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":passwd", $hashed2);
        $result = $statement->execute();
        $dbh=null;
        return;
    }catch (PDOException $e) {
        print "Error changing password! Make sure all fields are filled!" . $e->getMessage() . "<br/>";
        die();
    }
}


function registerCheck($user) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT count(*) FROM customer where username = :username");
        $statement->bindParam(":username", $user);
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row[0];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function register($user, $passwd, $first_name, $last_name, $email, $address) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);
        $statement = $dbh->prepare("SELECT count(*) from customer");
        $statement->execute();
        $row=$statement->fetch();
        $customer_id = $row[0];
        $statement = $dbh->prepare("INSERT INTO customer (customer_id, username, password, first_name, last_name, email, shipping_address) values (100 + $customer_id, :username, :passwd, :first_name, :last_name, :email, :address)");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":passwd", $hashed);
        $statement->bindParam(":first_name", $first_name);
        $statement->bindParam(":last_name", $last_name);
        $statement->bindParam(":email", $email);
        $statement->bindParam(":address", $address);
        $result = $statement->execute();
        $dbh=null;
        return;
    }catch (PDOException $e) {
        print "Error signing up! Try shortening length of inputted data or making sure all fields are filled" . $e->getMessage() . "<br/>";
        die();
    }
}

function passwordCheck($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);
        $statement = $dbh->prepare("SELECT count(*) FROM customer ".
        "where username = :username and password = :password");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row[0];
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function passwordUpdate($user, $old_passwd, $new_passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $old_passwd);
        $hashed2 = hash('sha256', $new_passwd);
        $statement = $dbh->prepare("UPDATE customer set password = :passwd".
        " where username = :username and password = :oldPasswd");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":passwd", $hashed2);
        $statement->bindParam(":oldPasswd", $hashed);
        $result = $statement->execute();
        $dbh=null;
        return;
    }catch (PDOException $e) {
        print "Error changing password! Make sure all fields are filled!" . $e->getMessage() . "<br/>";
        die();
    }
}

# we can be assured the customer does exist when this method is used, but -1 is used as a failsafe value
function get_cust_id($username, $password) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT ifnull((select customer_id from customer where username = :username and password = :password), -1) id");
        $statement->bindParam(":username", $username);
        $statement->bindParam(":password", hash('sha256', $password));
        $statement->execute();
        return $statement->fetch()[0];
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

# we can be assured the employee does exist when this method is used, but -1 is used as a failsafe value
function get_emp_id($username, $password) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT ifnull((select employee_id from employee where username = :username and password = :password), -1) id");
        $statement->bindParam(":username", $username);
        $hashed = hash('sha256', $password);
        $statement->bindParam(":password", $hashed);
        $statement->execute();
        return $statement->fetch()[0];
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

?>

