# Online Student Registration Application

## Project files
- `index.php` — registration form, server-side validation and formatted success page.
- `assets/style.css` — responsive styling.
- `assets/script.js` — JavaScript/jQuery validation and page footer year.
- `Dockerfile` — configuration for deploying the PHP application on Render.

## Deploy on Render
1. Upload all files and the `assets` folder to a GitHub repository. Keep the folder structure.
2. In Render, choose **New +** > **Web Service**.
3. Connect the GitHub repository containing this project.
4. Select **Docker** as the runtime/environment if asked.
5. Choose an available instance plan and click **Deploy Web Service**.
6. When deployment finishes, open the `onrender.com` URL and test the registration form.

## Run locally with XAMPP
1. Copy this folder into `C:\xampp\htdocs\`.
2. Start Apache in XAMPP.
3. Open `http://localhost/online_registration_app/`.

Note: GitHub Pages does not execute PHP. This demo validates and displays submitted information but does not save it to a database. Render free web services may spin down after inactivity.
