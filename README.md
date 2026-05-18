# ResuMate AI - Free PHP Resume Builder

## Features
- 25+ HTML/CSS resume templates
- ATS and Normal template categories
- Template listing before login
- Resume form without login
- Preview resume
- Login/Register only when user clicks Download
- Print / Save as PDF support
- PHP + MySQL

## Setup
1. Extract folder into `C:\xampp\htdocs\`
2. Open phpMyAdmin
3. Import `database.sql`
4. Open:
   `http://localhost/resume_builder_free_php/index.php`

## Important
This version uses browser print to save PDF:
- Click Download PDF
- Login/Register
- Click "Save as PDF / Print"
- Select "Save as PDF"

For advanced direct PDF download, add Dompdf later.


## Admin Panel
URL:
http://localhost/resume_builder_free_php/admin/login.php

Login:
Username: admin
Password: admin123


## New Upgrade Features Added
1. Direct PDF generation support using Dompdf
2. AI resume summary generator with demo fallback
3. Drag & drop resume section order
4. Template color changer
5. Profile photo upload
6. Admin analytics
7. Resume public share link
8. Dark mode
9. Premium UI animations

## Direct PDF Setup
Install Composer, then open project folder in terminal and run:

composer require dompdf/dompdf

After that, `download.php` will generate direct PDF files.

## AI Summary Setup
Without API key, demo summary will generate automatically.

For real AI:
Set your OpenAI API key as environment variable:

OPENAI_API_KEY=your_api_key_here


## Admin Authentication Fix
Admin direct URL access is protected.
Open admin only from:

http://localhost/resume_builder_free_php/admin/login.php

Username: admin
Password: admin123

Protected pages:
- admin/dashboard.php
- admin/users.php
- admin/resumes.php
- admin/templates.php
- admin/analytics.php
