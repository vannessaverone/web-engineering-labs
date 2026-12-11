# Web Engineering Labs (PHP)

Two timed lab tests from **KK34703 Web Engineering** at Universiti Malaysia Sabah (2025/2026). Both build a student registration system, the second time with a proper MVC structure and a database.

| Folder | What it shows | Tech |
| --- | --- | --- |
| [`lab-test-1-registration`](lab-test-1-registration) | Registration form with server-side validation (required fields, age range, password length) and a confirmation page | PHP, HTML, CSS |
| [`lab-test-2-mvc`](lab-test-2-mvc) | The same system rebuilt in **Model-View-Controller** style: a router, a controller, a `User` model and separate views, saving students to MySQL | PHP (PDO), MySQL, HTML, CSS |

## Lab Test 2 highlights

- **MVC structure:** `index.php` routes `?action=` to `RegisterController`, which uses the `User` model and renders views from `views/`
- **Secure database access:** PDO prepared statements with bound parameters
- **Password hashing** with `password_hash()`
- **Input cleaning** with `htmlspecialchars()` and `strip_tags()`
- **List page** showing all registered students, newest first

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org/) and start Apache and MySQL.
2. Copy a lab folder into `htdocs`.
3. For Lab Test 2, import [`lab-test-2-mvc/schema.sql`](lab-test-2-mvc/schema.sql) in phpMyAdmin.
4. Open the folder in your browser, for example `http://localhost/lab-test-2-mvc/`.

Logos are not included, so pages show without them.

## Author

**Vannessa Verone Laurentius** · Software Engineering, UMS · [LinkedIn](https://www.linkedin.com/in/vannessa-verone-laurentius-385aa4294/)
