# AI-Based Electricity Bill Management System

HTML + CSS + JavaScript (front end) · PHP (back end) · MySQL (database) · XAMPP (local server) · Python / scikit-learn (ML)

## Run it on your own computer (without Claude)

1. Install XAMPP (https://www.apachefriends.org). Open the XAMPP Control Panel and **Start Apache** and **Start MySQL**.
2. Copy this whole `ai_ebill` folder into `C:\xampp\htdocs\`  (so you have `C:\xampp\htdocs\ai_ebill\index.php`).
3. Open http://localhost/phpmyadmin → **Import** tab → choose `database.sql` → **Go**. This creates the `ebill_db` database and tables.
4. (Optional, for real ML) Install Python from python.org (tick "Add to PATH"), then in Command Prompt run:
   `pip install scikit-learn numpy`
   If you skip this, the app still works: it uses a built-in PHP linear regression.
5. Open http://localhost/ai_ebill/seed_demo.php once to create a demo user, then http://localhost/ai_ebill/
   Login: **C1001 / demo123**  (or click "Register here" to create your own consumer).
6. Edit the code in Visual Studio Code. Refresh the browser to see changes.

If your database user/password differs, edit `config.php`. Python command is `PYTHON_CMD` in `config.php` (use `python3` on Mac/Linux).

## Files
| File | Module |
|---|---|
| register.php, index.php | Consumer Registration + login (CSRF protected, hashed passwords) |
| invoice.php | Printable bill receipt with slab-wise breakup |
| bill.php | Bill Generation (tariff in config.php) |
| history.php | Electricity Usage History (this month vs last month) |
| predict.php + ml/ml_engine.py | Bill Prediction (Linear Regression) |
| theft.php | Electricity Theft Detection (anomaly detection) |
| alerts.php | High Consumption Alert |
| trends.php | Monthly Usage Trend (bar chart, red = increase, green = decrease) |
| coach.php | AI Personal Electricity Coach |
| dashboard.php | Dashboard |
