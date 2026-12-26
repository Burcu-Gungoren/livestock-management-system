# Livestock Management System

A web-based livestock and farm management system developed using PHP and Microsoft SQL Server.

## Project Overview

This project provides a centralized platform for managing livestock, farm operations, employees, veterinary appointments, health records, products, sales and feed inventory.

## Features

| Module | Operations |
| --- | --- |
| Animal Management | Create, Read, Update, Delete |
| Farm Management | Create, Read, Update, Delete |
| Employee Management | Create, Read, Update, Delete |
| Appointment Management | Create, Read, Update, Delete |
| Animal Health Records | Create, Read, Update, Delete |
| Sales Management | Create, Read, Update, Delete |
| Product Management | Create, Read, Update, Delete |
| Feed Inventory Management | Create, Read, Update, Delete |

## Technologies Used

- PHP
- HTML5
- CSS3
- Microsoft SQL Server 2022
- SQL
- PDO (PDO_SQLSRV)

## Technical Features

- CRUD operations across eight management modules
- Relational database with eight tables
- Primary and foreign key constraints
- Cascading delete operations
- Database-level validation
- PDO database connectivity
- Windows Authentication
- Modular project structure

## Database

The database schema is available in:

`database/schema.sql`

The schema contains table definitions and relational constraints without personal or production data.

## Installation

### Prerequisites

- PHP
- Apache or XAMPP
- Microsoft SQL Server
- SQL Server Management Studio (SSMS) or sqlcmd
- Microsoft PDO Driver for SQL Server

### Setup

1. Clone or download the repository.
2. Place the project in your web server directory.
3. Execute `database/schema.sql` on a SQL Server instance where the database does not already exist.
4. Copy `includes/db_connect.example.php` to `includes/db_connect.php`.
5. Update the server name in the connection file if necessary.
6. Ensure Windows Authentication permissions are configured.
7. Start Apache and SQL Server.
8. Open the project in your browser.

For XAMPP, if the project folder is named `hayvancilik`:

`http://localhost/hayvancilik/`

## Security

Local database configuration is excluded from version control using `.gitignore`.

## Developer

**Neriman Burcu Güngören**

Computer Engineering Student
