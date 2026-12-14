# Q4A
select product_id, new_price historic_price from productHistory where old_price != new_price;
# Insert fills the new_price field. Any price change alters the new_price field as well.

select * from productHistory;

# Q4B

select product_id, new_price from productHistory ph 
where (time_to_sec(timediff(time, '2026-10-22 17:00:00'))) < 0 
and product_id = 1001
and (old_price != new_price or action = 'INSERT') 
order by time desc limit 1;

select old_val from (select distinct product_id, 
(select new_price from productHistory 
where (time_to_sec(timediff(time, '2026-10-22 17:00:00'))) < 0 
and product_id = ph.product_id
and (old_price != new_price or action = 'INSERT') 
order by time desc limit 1) old_val
from productHistory ph) old_val_table;
# SQL for finding last set new_price prior foe each product to the window

select new_price from productHistory ph where old_price != new_price
and (time_to_sec(timediff(time, '2026-10-22 17:00:00'))) < 0
and (time_to_sec(timediff(time, '2026-10-08 17:00:00'))) >= 0
union 
select old_val from (select distinct product_id, 
(select new_price from productHistory 
where (time_to_sec(timediff(time, '2026-10-22 17:00:00'))) < 0 
and product_id = ph.product_id
and (old_price != new_price or action = 'INSERT') 
order by time desc limit 1) old_val
from productHistory ph) old_val_table;

drop view if exists range_prices;
create view range_prices as 
	select new_price from productHistory ph where old_price != new_price
	and (time_to_sec(timediff(time, '2026-10-22 17:00:00'))) < 0
	and (time_to_sec(timediff(time, '2026-10-08 17:00:00'))) >= 0
	union 
	select old_val from (select distinct product_id, 
	(select new_price from productHistory 
	where (time_to_sec(timediff(time, '2026-10-22 17:00:00'))) < 0 
	and product_id = ph.product_id
	and (old_price != new_price or action = 'INSERT') 
	order by time desc limit 1) old_val
	from productHistory ph) old_val_table;

select min(new_price), max(new_price) from range_prices;

# Q4B

delimiter //
drop procedure if exists print_price_range //
create procedure print_price_range (
    in in_start_time timestamp,
    in in_end_time timestamp
)
begin 
	select min(new_price) lowest, max(new_price) highest 
	from (select new_price from productHistory ph where old_price != new_price
		and (time_to_sec(timediff(time, in_end_time))) < 0
		and (time_to_sec(timediff(time, in_start_time))) >= 0
		union 
		select old_val from (select distinct product_id, 
		(select new_price from productHistory 
		where (time_to_sec(timediff(time, in_end_time))) < 0 
		and product_id = ph.product_id
		and (old_price != new_price or action = 'INSERT') 
		order by time desc limit 1) old_val
		from productHistory ph) old_val_table) 
	results;
end //
delimiter ;

call print_price_range('2026-10-08 17:00:00', '2026-10-22 17:00:00');

select * from productHistory ph where (time_to_sec(timediff(time, '2026-10-08 17:00:00'))) >= 0 order by time;

# Q4C
select product_id, sum(quantity) quantity_sold from hasProduct 
where order_number not in 
(select order_number from orders where status = 'cancelled') 
group by product_id;

select * from hasProduct;

# Q4D
select product_id, product_name, (threshold - act_stock) quantity_needed from product where act_stock < threshold;

select price from product where product_id = 1008;



