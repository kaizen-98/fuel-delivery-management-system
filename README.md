Fuel Delivery Management System

A Laravel-based web application for managing customers and fuel deliveries.
This project simulates an internal business tool similar to what a fuel supply company might use to manage delivery operations.

Project Overview

The Fuel Delivery Management System allows users to manage customers and track fuel delivery orders through a simple dashboard.

The system was developed using Laravel, PHP, and MySQL, following the MVC architecture.

Features
Dashboard

View total number of customers

View total number of deliveries

View number of pending deliveries

Customer Management

Create new customers

View customer list

Edit customer information

Delete customers

Delivery Management

Create delivery orders

Assign deliveries to customers

Track fuel type and quantity

Set delivery date

Update delivery status

Edit and delete deliveries

Technology Stack

PHP

Laravel Framework

MySQL

Blade Templates

HTML / CSS

Database Structure
Customers Table
Column	Description
id	Customer ID
name	Customer name
company_name	Company name
email	Customer email
phone	Phone number
address	Address
Deliveries Table
Column	Description
id	Delivery ID
customer_id	Linked customer
fuel_type	Type of fuel
quantity_litres	Fuel quantity
delivery_date	Delivery date
status	Delivery status

Relationship:

Customer
   |
   |------ Deliveries

One customer can have multiple deliveries.

Installation

Clone the repository:

git clone https://github.com/YOUR_USERNAME/fuel-delivery-management-system.git

Navigate into the project folder:

cd fuel-delivery-management-system

Install dependencies:

composer install

Create environment file:

cp .env.example .env

Generate application key:

php artisan key:generate

Configure database connection inside .env.

Run the application:

php artisan serve

Then open:

http://127.0.0.1:8000
Screenshots

You can add screenshots here after running the application.

Example:

Dashboard view
Customers management
Deliveries management
Author

Mo Alnasseri

Software Developer
Manchester, UK

MVC Architecture

Git & GitHub
