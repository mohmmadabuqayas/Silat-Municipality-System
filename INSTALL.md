# Installation Guide

## Requirements

- WampServer
- PHP
- MySQL
- Web Browser

## Installation Steps

1. Download the project from GitHub.
2. Extract the ZIP file.
3. Rename the extracted folder to portal-main.
4. Copy the folder into the WampServer www directory.
5. Start WampServer.
6. Open http://localhost/phpmyadmin/
7. Import database.sql.
8. Check the connection settings in backend/db.php.
9. Create an uploads/complaints directory inside the project.

## Create Admin Account

Open a terminal inside the project directory.

Run:

php create-admin.php

If PHP is not recognized, use the full path to php.exe.

Enter a username and a unique password of at least
12 characters.

## Run the Website

http://localhost/portal-main/

## Admin Login

http://localhost/portal-main/admin-login.php

## Testing

1. Submit a complaint using fictional information.
2. Log in to the admin dashboard.
3. View the complaint.
4. Update the complaint status.
5. Check the dashboard statistics.

## Security

- Do not publish passwords.
- Do not upload private citizen information.
- Use fictional information for testing.
- Review security before public deployment.

## Project Type

Unofficial educational student project.

## Original Project

https://github.com/Akthamturk/portal
