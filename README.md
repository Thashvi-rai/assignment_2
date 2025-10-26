# Online Application / Registration Form

This is a small PHP web application that provides an online application/registration form. It uses HTML, CSS, JavaScript (jQuery) and PHP to accept user input and display the submitted data in a formatted view suitable for printing or saving as PDF.

Files
- `index.php` - Main single-file application: shows form, validates on server and displays formatted result on success.
- `assets/css/styles.css` - Styling for the form and result.
- `assets/js/script.js` - Client-side validation and print handling.

How to run (Quick)

Option A — PHP built-in server (recommended for testing):

Open a terminal (cmd.exe) and run:

```bat
cd "c:\Users\Thashvi Rai\OneDrive\Desktop\web_assignment\assignment_2"
php -S localhost:8000
```

Then open http://localhost:8000/ in your browser.

Option B — XAMPP or other local server

Copy the project folder into your web server's document root (for XAMPP it's usually `C:\xampp\htdocs`) and access it via http://localhost/assignment_2/

Notes
- Client-side validation is provided via jQuery, and server-side validation is performed in PHP. Always trust server-side validation for security.
- No persistent storage is used; form submissions are shown on-screen only.

License: MIT
