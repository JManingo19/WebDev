# PrimeEstates - Real Estate Management System
### Built with PHP, MySQL, Bootstrap 5 & XAMPP

---

## ⚡ Quick Setup (5 Minutes)

### Step 1 — Copy to XAMPP
Copy the entire `realestate` folder into your XAMPP `htdocs` directory:
```
C:\xampp\htdocs\realestate\   (Windows)
/opt/lampp/htdocs/realestate/ (Linux/Mac)
```

### Step 2 — Start XAMPP
Start both **Apache** and **MySQL** from the XAMPP Control Panel.

### Step 3 — Import the Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **"Import"** tab at the top
3. Click **"Choose File"** and select `database.sql` from this folder
4. Click **"Go"** to import

### Step 4 — Access the Site
Open your browser and visit:
```
http://localhost/realestate
```

---

## 🔑 Default Login Credentials

| Role  | Email                     | Password |
|-------|---------------------------|----------|
| Admin | admin@realestate.com      | password |
| Agent | agent@realestate.com      | password |

---

## 📁 Project Structure

```
realestate/
├── index.php              ← Homepage with hero & featured properties
├── properties.php         ← Browse & search all properties
├── property.php           ← Single property detail & inquiry form
├── login.php              ← User login
├── register.php           ← User registration
├── logout.php             ← Logout handler
├── favorites.php          ← Saved favorites (logged-in users)
├── toggle_favorite.php    ← Add/remove favorites
├── database.sql           ← MySQL database schema + seed data
│
├── includes/
│   ├── config.php         ← DB config, helper functions, session
│   ├── header.php         ← Public navbar + head HTML
│   └── footer.php         ← Footer + scripts
│
├── admin/
│   ├── dashboard.php      ← Admin dashboard with stats
│   ├── properties.php     ← Manage all properties
│   ├── property_add.php   ← Add new property with image upload
│   ├── property_edit.php  ← Edit existing property
│   ├── property_delete.php← Delete property
│   ├── inquiries.php      ← View & manage inquiries
│   ├── users.php          ← Manage users & roles (admin only)
│   ├── header.php         ← Admin sidebar + topbar
│   └── footer.php         ← Admin footer
│
├── assets/
│   ├── css/style.css      ← Main stylesheet
│   ├── js/main.js         ← JavaScript helpers
│   └── images/            ← Static images (placeholder)
│
└── uploads/               ← Property images uploaded by agents
```

---

## ✅ Features

### Public (No Login Required)
- Browse all available property listings
- Search/filter by city, type, listing (sale/rent), price range, bedrooms
- View full property details with agent contact info
- Send inquiry about any property
- View similar properties

### Registered Users
- Register & login accounts
- Save/remove favorite properties
- Pre-filled inquiry forms with account info

### Agent / Admin Panel
- Dashboard with live stats (properties, inquiries, users)
- Add, edit, delete property listings
- Upload property images
- Mark properties as featured (shown on homepage)
- View and manage all inquiries
- Admin-only: manage all users & assign roles

---

## 🗃️ Database Tables

| Table       | Description                          |
|-------------|--------------------------------------|
| users       | Registered users with roles          |
| properties  | All property listings                |
| inquiries   | Messages sent by visitors/users      |
| favorites   | User's saved properties              |

---

## 🔧 Configuration

Edit `includes/config.php` to change:
- `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` — database settings
- `SITE_URL` — change if using a different folder name
- `UPLOAD_DIR` / `UPLOAD_URL` — image upload path

---

## 📝 Notes
- Make sure the `uploads/` folder is **writable** (chmod 755 on Linux)
- Supported image formats: JPG, PNG, GIF, WebP (max 5MB)
- The system uses PHP `password_hash()` for secure passwords
- All user inputs are sanitized against XSS
- Prepared statements used for SQL injection protection
