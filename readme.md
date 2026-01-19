# Bulk Order Assignment System

A backend system to assign customer orders to couriers in bulk, built using **PHP (XAMPP)** and **MySQL**.  
The system ensures location-based assignment, courier capacity enforcement, and data consistency.


## Problem Statement

In a real-world order management system, thousands of orders are created daily and must be assigned efficiently to couriers.  
This system is designed to handle bulk assignment while ensuring:

- Orders are assigned based on delivery location
- Courier daily capacity is not exceeded
- Duplicate assignments are prevented
- Partial assignment is supported


## Tech Stack

- **Backend Language:** PHP  
- **Database:** MySQL (via XAMPP / phpMyAdmin)  
- **Server:** Apache (XAMPP)  
- **IDE:** VS Code  


## 🗂️ Project Structure

bulk-order-assignment/
│
├── api/
│   ├── assignments/
│   │   └── get_results.php
│   │
│   ├── couriers/
│   │   └── get_available.php
│   │
│   └── orders/
│       ├── bulk_assign.php
│       └── get_unassigned.php
│
├── config/
│   └── database.php
│
├── database/
│   ├── schema.sql
│   └── sampleData.sql
│
└── readme.md


## Database Design

### Tables Used

- **orders** – stores customer orders
- **couriers** – stores courier details and load
- **courier_serviceable_locations** – maps couriers to locations
- **order_assignments** – stores assignment results

Courier load is tracked using the column: 
couriers.current_assigned_count

## API Endpoints

### 1. Fetch Unassigned Orders
GET /api/orders/get_unassigned.php

### 2. Fetch Available Couriers
GET /api/couriers/get_available.php?city=Delhi&zone=South

### 3️. Bulk Assign Orders
GET /api/orders/bulk_assign.php

This endpoint:
- Picks orders with status `NEW`
- Assigns them to eligible couriers
- Updates courier load and order status
- Uses database transactions for safety

### 4️. View Assignment Results
GET /api/assignments/get_results.php?date=YYYY-MM-DD


##  Assignment Logic

1. Fetch orders with `status = NEW`
2. Match couriers based on city and zone
3. Validate courier capacity
4. Assign order if capacity is available
5. Update:
   - `orders.status`
   - `couriers.current_assigned_count`
   - `order_assignments` table
6. Mark order as `UNASSIGNED` if no courier is available

---

## Data Consistency & Safety

- Database transactions ensure atomic operations
- Unique constraint on `order_id` prevents duplicate assignment
- Partial assignment is allowed and handled safely


##  How to Run Locally (XAMPP)

1. Start **Apache** and **MySQL** in XAMPP
2. Place project inside:
C:\xampp\htdocs\
3. Import `schema.sql` and `sample_data.sql` using phpMyAdmin
4. Open browser and test APIs using:
http://localhost/bulk-order-assignment/


## Features Implemented

- Bulk processing of orders
- Location-based courier assignment
- Courier capacity enforcement
- Duplicate assignment prevention
- Real database-backed implementation


##  Notes

This project focuses on backend logic and database consistency.  
It is designed to scale for thousands of orders per day using batching and transactions.


## Author

Developed as part of a backend assignment to demonstrate:
- Database design
- API development
- Bulk processing logic
- Real-world system thinking