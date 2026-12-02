ram@ram:~$ sudo /opt/lampp/bin/mysql -u root
[sudo] password for ram: 

create database restaurant_db;
use restaurant_db;

MariaDB [restaurant_db]> create table users(id int primary key auto_increment,name varchar(20),email varchar(20) unique,password varchar(255),mobile varchar(20),DOB date,food_pre enum("veg","Non-Veg"),city enum("Mumbai","Pune","Nashik"),address varchar(100));

MariaDB [restaurant_db]> desc users;
+----------+--------------------------------+------+-----+---------+----------------+
| Field    | Type                           | Null | Key | Default | Extra          |
+----------+--------------------------------+------+-----+---------+----------------+
| id       | int(11)                        | NO   | PRI | NULL    | auto_increment |
| name     | varchar(20)                    | YES  |     | NULL    |                |
| email    | varchar(20)                    | YES  | UNI | NULL    |                |
| password | varchar(255)                   | YES  |     | NULL    |                |
| mobile   | varchar(20)                    | YES  |     | NULL    |                |
| DOB      | date                           | YES  |     | NULL    |                |
| food_pre | enum('veg','Non-Veg')          | YES  |     | NULL    |                |
| city     | enum('Mumbai','Pune','Nashik') | YES  |     | NULL    |                |
| address  | varchar(100)                   | YES  |     | NULL    |                |
+----------+--------------------------------+------+-----+---------+----------------+
9 rows in set (0.002 sec)

MariaDB [restaurant_db]> create table menu(id int auto_increment,dish_name varchar(50),category varchar(100),food_type varchar(20),price decimal(10,2),availabe_date date,description varchar(50));
ERROR 1075 (42000): Incorrect table definition; there can be only one auto column and it must be defined as a key
MariaDB [restaurant_db]> create table menu(id int primary key auto_increment,dish_name varchar(50),category varchar(100),food_type varchar(20),price decimal(10,2),availabe_date date,description varchar(50));
Query OK, 0 rows affected (1.090 sec)

MariaDB [restaurant_db]> desc menu;
+---------------+---------------+------+-----+---------+----------------+
| Field         | Type          | Null | Key | Default | Extra          |
+---------------+---------------+------+-----+---------+----------------+
| id            | int(11)       | NO   | PRI | NULL    | auto_increment |
| dish_name     | varchar(50)   | YES  |     | NULL    |                |
| category      | varchar(100)  | YES  |     | NULL    |                |
| food_type     | varchar(20)   | YES  |     | NULL    |                |
| price         | decimal(10,2) | YES  |     | NULL    |                |
| availabe_date | date          | YES  |     | NULL    |                |
| description   | varchar(50)   | YES  |     | NULL    |                |
+---------------+---------------+------+-----+---------+----------------+
7 rows in set (0.015 sec)


MariaDB [restaurant_db]> select * from users;
+----+------+---------------+--------------------------------------------------------------+-----------+------------+----------+--------+-----------------------------------------------------------------------------------+
| id | name | email         | password                                                     | mobile    | DOB        | food_pre | city   | address                                                                           |
+----+------+---------------+--------------------------------------------------------------+-----------+------------+----------+--------+-----------------------------------------------------------------------------------+
|  1 | tom  | tom@gmail.com | $2y$12$NL4KegCkUViYEvEi09TH4.9XP5yUk.dJ7lzJbI6C6.omegofQTCGK | 111111111 | 2026-12-02 | veg      | Mumbai | 205/2B, Suncity phase 2 , Thakur village
Thakur village, Kandiwali (east) 400101 |
+----+------+---------------+--------------------------------------------------------------+-----------+------------+----------+--------+-----------------------------------------------------------------------------------+
1 row in set (0.001 sec)


MariaDB [restaurant_db]> select * from menu;
+----+-----------+----------+-----------+----------+---------------+---------------+
| id | dish_name | category | food_type | price    | availabe_date | description   |
+----+-----------+----------+-----------+----------+---------------+---------------+
|  1 | fish      | fry      | non-veg   |     NULL | 2026-12-15    | ejhfhvbefbv   |
|  2 | fish      | fry      | veg       |  2500.00 | 2026-12-15    |               |
|  3 | chiekn    | cruuy    | non-veg   | 25000.00 | 2026-12-31    | erkvbehvbfhi  |
|  4 | egg       | fry      | non-veg   |  1500.00 | 2026-12-24    | efvhbefvibf   |
|  5 | egg       | cruuy    | non-veg   |  5400.00 | 2026-12-18    | fvfebvefivbfd |
|  6 | flower    | fry      | veg       |  2345.00 | 2026-12-09    | ergtrhtrb     |
|  7 | flower    | boiled   | veg       |  2345.00 | 2026-12-24    | ejhvbfhvb     |
|  8 | dal       | fry      | veg       |   200.00 | 2026-12-25    | edhcvd        |
|  9 | squids    | boiled   | non-veg   |  5400.00 | 2027-01-01    | jefhvbiefv    |
| 10 | dal       | cruuy    | veg       |  2345.00 | 2026-12-25    | ergergrg      |
| 11 | channa    | cruuy    | veg       |   500.00 | 2026-12-24    | erjfhb        |
+----+-----------+----------+-----------+----------+---------------+---------------+
11 rows in set (0.000 sec)


