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
        $statement = $dbh->prepare("SELECT category_name, product_name, description, price, act_stock, 
            product_id FROM product where category_name = :category and discontinued != 'yes'");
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

function change_prod_price($prodID, $newPrice, $empID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("CALL log_product_update(:prodID, 'UPDATE', 
            (select price from product where product_id = :prodID), :newPrice, 
            (select act_stock from product where product_id = :prodID), 
            (select act_stock from product where product_id = :prodID), 
            :empID, null, null)");
        $statement->bindParam(":prodID", $prodID);
        $statement->bindParam(":newPrice", $newPrice);
        $statement->bindParam(":empID", $empID);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function change_prod_stock($prodID, $newStock, $empID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("CALL log_product_update(:prodID, 'UPDATE', 
            (select price from product where product_id = :prodID), 
            (select price from product where product_id = :prodID),
            (select act_stock from product where product_id = :prodID), :newStock, 
            :empID, null, null)");
        $statement->bindParam(":prodID", $prodID);
        $statement->bindParam(":newStock", $newStock);
        $statement->bindParam(":empID", $empID);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function get_cart_data($custID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT product_id, (select p.product_name from product p where p.product_id = hic.product_id), 
            (select price from product p where p.product_id = hic.product_id) price, 
            quantity, (select price * quantity) subtotal from hasInCart hic where hic.customer_id = :custID");
        $statement->bindParam(":custID", $custID);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function get_cart_total($custID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT sum((select price from product p where p.product_id = hic.product_id) * quantity) 
            from hasInCart hic where hic.customer_id = :custID");
        $statement->bindParam(":custID", $custID);
        $statement->execute();
        return $statement->fetch()[0];
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function update_cart($prodID, $newAmt, $custID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("UPDATE hasInCart set quantity = :newAmt where customer_id = :custID and product_id = :prodID");
        $statement->bindParam(":prodID", $prodID);
        $statement->bindParam(":newAmt", $newAmt);
        $statement->bindParam(":custID", $custID);
        $statement->execute();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function remove_from_cart($prodID, $custID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("DELETE from hasInCart where customer_id = :custID and product_id = :prodID");
        $statement->bindParam(":prodID", $prodID);
        $statement->bindParam(":custID", $custID);
        $statement->execute();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function add_to_cart($prodID, $newAmt, $custID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT quantity from hasInCart where customer_id = :custID and product_id = :prodID");
        $statement->bindParam(":prodID", $prodID);
        $statement->bindParam(":custID", $custID);
        $statement->execute();
        $oldVal = $statement->fetch();

        if($oldVal == null) {
            $statement = $dbh->prepare("INSERT into hasInCart values (:custID, :prodID, :newAmt)");
            $statement->bindParam(":prodID", $prodID);
            $statement->bindParam(":newAmt", $newAmt);
            $statement->bindParam(":custID", $custID);
            $statement->execute();
        }else{
            update_cart($prodID, $newAmt + $oldVal[0], $custID);
        }
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function verify_cart($custID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT (select p.product_name from product p where p.product_id = hic.product_id) name, 
            (hic.quantity <= (select if(p.discontinued = 'yes', 0, act_stock) 
                from product p where p.product_id = hic.product_id)) isValid
            from hasInCart hic where hic.customer_id = :custID");
        $statement->bindParam(":custID", $custID);
        $statement->execute();
        return $statement->fetchAll();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function verify_cart_invalids_exist($inTable) {
    if(sizeof($inTable) == 0) {
        return 1;
    }
    foreach ($inTable as $row) {
        if($row[1] == 0) {
            return 1;
        }
    }
    return 0;
}

function deploy_order($custID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("CALL checkout(:custID, @order_id, @out_of_stock)");
        $statement->bindParam(":custID", $custID);
        $statement->execute();
        $statement = $dbh->prepare("SELECT @order_id");
        $statement->execute();
        return $statement->fetch();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

?>
