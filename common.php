<?php
require "dbProject.php";
function get_emp_products() {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT product_id, product_name, category_name, price, act_stock, threshold, discontinued FROM product");
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function get_products($category)
{
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT category_name, product_name, description, price, act_stock FROM product where category_name = :category and discontinued != 'yes'");
        $statement->bindParam(":category", $category);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
?>
<?php
function get_category()
{
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT category_name FROM category");
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function get_orders($username)
{
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT order_number, time, status, total from orders natural join customer where username = :username");
        $statement->bindParam(":username", $username);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
function get_ProductOrders($username, $ordernumber)
{
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT product_id, product_name, ordered_price, quantity from ((customer natural join orders) natural join hasProduct) natural join product where username = :username and order_number = :ordernumber");
        $statement->bindParam(":username", $username);
        $statement->bindParam(":ordernumber", $ordernumber);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}



function get_stock_history($prodID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT time, action, old_stock, new_stock, 
            (select ph.new_stock - (select ifnull((select ph.old_stock), 0))) diff,
            (select IFNULL((select username from employee e where e.employee_id = ph.employee_id), 
            (select username from customer c where c.customer_id = ph.customer_id))) user,
            order_id from productHistory ph 
            where (old_stock <> new_stock or isnull(old_stock)) and product_id = :prodID");
        $statement->bindParam(":prodID", $prodID);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function get_price_history($prodID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT time, action, old_price, new_price, 
            (select CONCAT(round(((ph.new_price / ph.old_price) - 1) * 100, 1), '%')) diff,
            (select username from employee e where e.employee_id = ph.employee_id) user
            from productHistory ph 
            where (old_price <> new_price or isnull(old_price)) and product_id = :prodID");
        $statement->bindParam(":prodID", $prodID);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function change_prod_price($prodID, $newPrice) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("CALL log_product_update(:prodID, 'UPDATE', 
            (select price from product where product_id = :prodID), :newPrice, 
            (select act_stock from product where product_id = :prodID), 
            (select act_stock from product where product_id = :prodID), 
            1, null, null)"); # NOTE!!! Employee ID hard set to 1, PLEASE FIX TO PROPER FETCH
        $statement->bindParam(":prodID", $prodID);
        $statement->bindParam(":newPrice", $newPrice);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function change_prod_stock($prodID, $newStock) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("CALL log_product_update(:prodID, 'UPDATE', 
            (select price from product where product_id = :prodID), 
            (select price from product where product_id = :prodID),
            (select act_stock from product where product_id = :prodID), :newStock, 
            1, null, null)"); # NOTE!!! Employee ID hard set to 1, PLEASE FIX TO PROPER FETCH
        $statement->bindParam(":prodID", $prodID);
        $statement->bindParam(":newStock", $newStock);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

?>
