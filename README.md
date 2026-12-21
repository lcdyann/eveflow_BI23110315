# Eveflow Go
EveFlow Go is a web-based campus event management system (procedural PHP + MariaDB).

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
- Git: git version 2.45.1.windows.1

## Known baseline defects (v1.0)
- Notifications were saved but not displayed because the public, staff and student events/notification.php pages loaded config.php from a wrong relative path. **Fixed in CR-002.**
- Five files loaded notification_helper.php from a missing includes/ folder, so creating, deleting or approving an event failed. **Fixed in CR-003.**
- The project only runs from the folder name `eveflow_BI23110315` because file paths are fixed in the code.
- auth/register_action.php redirects to /cems_BI23110315/ (former folder name), so the page after registration shows Not Found. Future CR-004.
- staff/ and student/events/edit_action.php pass 19 bind_param types for 18 variables, so saving an edited event fails. Future CR-005.

## CR-002: Notification Display Fix
The incorrect relative path to the root configuration file was corrected in the following files:
- student/events/notification.php
- staff/events/notification.php
- public/events/notification.php

## Verification (CR-002)
- Student notification display: Passed
- Staff notification display: Passed
- Public notification display: Passed
- Recipient isolation: Passed
- Unauthenticated access restriction: Passed
- PHP syntax validation: Passed