select * from employee;
call create_employee(3, 'newhire', 'newhire@email.com');
select * from employee;

select * from category;
call insert_category('newcat', 'Not a cat, but a category');
select * from category;

select * from product;
call insert_product(1011, 'newprod', 'It does something', 32.45, 10, 100, null, 'no', 'newcat');
select * from product;

select * from productHistory ph;
call log_product_update(1011, 'UPDATE', 32.45, 23.21, 100, 100, 2, null, null);
call log_product_update(1011, 'UPDATE', 23.21, 23.21, 100, 200, null, 100, 10);
select * from productHistory ph;

select * from orders;
select * from hasInCart hic where hic.customer_id = 100;
call checkout(100, @order_id, @out_of_stock);
select * from hasProduct hp;
select @order_id;
select @out_of_stock;

select * from hasInCart hic where hic.customer_id = 101;
call checkout(101, @order_id, @out_of_stock);
select * from hasInCart hic where hic.customer_id = 101;
select * from orders;
select @order_id;
select @out_of_stock;

update product p set p.product_id = 2000 where p.product_id = 1001;
select * from product;

set @reset_sample_data = 0;
delete from product p where p.product_id = 1001;
select * from product;

set @reset_sample_data = 1;
delete from product p where p.product_id = 1001;




