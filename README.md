Online Application / Registration Form

Overview
- A minimal web application built with PHP (server), HTML, CSS, JavaScript, and jQuery.
- The form accepts user input and on submission sends it to `submit.php` which returns JSON. The client renders the formatted result without a page reload.

Files
- index.php - form and page shell
- submit.php - processes POSTed form, sanitizes input, returns JSON
- css/style.css - styles
- js/app.js - jQuery client logic
- Dockerfile - container image using php:apache for easy hosting

Run locally (requires PHP or Docker)

Option A: Using PHP's built-in server (Windows PowerShell)
1. Open PowerShell in the project folder (where index.php is located)
2. Run:

```powershell
php -S 0.0.0.0:8080
```

3. Open your browser to http://localhost:8080/index.php

Option B: Using Docker
1. Build the image:

```powershell
docker build -t application-form .
```

2. Run the container:

```powershell
docker run --rm -p 8080:80 application-form
```

3. Open http://localhost:8080

Deployment notes
- You can deploy this Docker image to any container-friendly host: Render, Fly.io, DigitalOcean App Platform.
- Or use a shared PHP host (upload files) like 000webhost, InfinityFree, etc.

Security
- This example performs minimal sanitization for demonstration only. For production, add CSRF protection, rate-limiting, stronger input validation, and store submissions in a database.

Next steps (optional)
- Persist submissions to a database (MySQL/Postgres)
- Add server-side validation and file uploads
- Add simple admin view to list submissions
