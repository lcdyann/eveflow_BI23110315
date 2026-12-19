# EveFlow Go

Event management web system (procedural PHP + MariaDB).

## Setup
1. Install XAMPP and start Apache and MySQL.
2. Clone into `C:/xampp/htdocs/eveflow_BI23110315` (this exact folder name is required because `config.php` uses a fixed folder path).
3. In phpMyAdmin, create database `eveflow_BI23110315` and import `eveflow_bi23110315.sql`.
4. Open `http://localhost/eveflow_BI23110315/`.

## Test accounts
Dummy accounts are included in the SQL file (admin, staff, student, public).

## Versions
- PHP: 8.5.12
- MariaDB: 10.11.16
- Git: git version 2.45.1.windows.

## Known baseline defects (v1.0)
- Notifications are saved to the `notifications` table but are not displayed on the notifications page.
- The project only runs from the folder name `eveflow_BI23110315` because file paths are fixed in the code.