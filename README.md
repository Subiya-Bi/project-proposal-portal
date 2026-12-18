# Student Project Proposal Portal

A web application where students submit a project proposal through an online form.
Programming Assignment 2: Web Application.

**Live demo:** _add your hosted link here_

## Tech stack
| Layer | Used |
|---|---|
| Frontend | HTML, CSS, JavaScript, jQuery, Bootstrap 5 |
| Backend | PHP (scratch-coded, object-oriented mysqli as in Experiment 8) |
| Database | MySQL |

## Features
- Registration form: team leader details, department/semester dropdowns, team members, project title,
  domain (radio buttons), technologies (multiple checkboxes), abstract, preferred guide, file upload, declaration
- jQuery validation on every field (USN format, email, 10-digit phone, abstract length, file type and size)
- jQuery animations: sections fade in, error messages slide in, active section highlight, button shake on errors,
  live character counter, live table search
- Server-side PHP validation of the same rules
- Uploaded document saved to `uploads/` with a unique file name (PDF/DOC/DOCX, max 2 MB)
- Multiple checkbox selections stored as one comma-separated value and shown as badges
- Data inserted with a prepared statement, then fetched back and shown in a styled card after submission
- `view.php` lists all records in a table; `view.php?id=N` shows one record in full

## Project structure
```
index.php          form page
submit.php         validate → upload file → insert → fetch → display
view.php           fetch and display all / one record
schema.sql         table definition
config.sample.php  template for hosting database details
includes/          db.php (connection), functions.php, header.php, footer.php
assets/css/        style.css
assets/js/         script.js (jQuery validation + animations)
uploads/           uploaded documents
```

## Run locally (XAMPP)
1. Copy the folder into `C:\xampp\htdocs\project-proposal-portal`
2. Start Apache and MySQL in the XAMPP control panel
3. Open http://localhost/phpmyadmin → SQL tab → run:
   `CREATE DATABASE proposaldb;` then select `proposaldb` and import `schema.sql`
4. Open http://localhost/project-proposal-portal

## Host on InfinityFree (free PHP + MySQL)
1. Sign up at infinityfree.com → **Create Account** → pick a free subdomain
2. Control Panel → **MySQL Databases** → create a database named `proposaldb`
   (note the hostname, username, password and full database name shown there)
3. Click **phpMyAdmin** next to the database → **Import** → choose `schema.sql` → Go
4. On your computer, copy `config.sample.php` to `config.php` and fill in those four values
5. Open the **File Manager** → go into `htdocs` → upload all project files and folders, including `config.php`
6. Visit your subdomain and submit a test proposal

`config.php` is listed in `.gitignore`, so your database password is never pushed to GitHub.

## Push to GitHub
```bash
git init
git add .
git commit -m "Student Project Proposal Portal"
git branch -M main
git remote add origin https://github.com/<your-username>/project-proposal-portal.git
git push -u origin main
```
