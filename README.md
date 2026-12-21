# EveFlow Go

EveFlow Go is a web-based campus event management system.

## Known baseline defects

- Notifications are saved to the notifications table but are not displayed on the notifications page. **Fixed in CR-002.**

## CR-002: Notification Display Fix

The incorrect relative path to the root configuration
file was corrected in the following files:

- student/events/notification.php
- staff/events/notification.php
- public/events/notification.php

## Verification

- Student notification display: Passed
- Staff notification display: Passed
- Public notification display: Passed
- Recipient isolation: Passed
- Unauthenticated access restriction: Passed
- PHP syntax validation: Passed