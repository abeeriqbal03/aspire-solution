# Aspire Solution — Premium Business Website

> **Smart Digital Growth Starts Here**
> A full-stack PHP + MySQL business website for Aspire Solution.

---

## 🗂️ Project Structure

```
aspire solution/
├── index.php              ← Homepage (all hero sections)
├── about.php              ← About Us page
├── services.php           ← All 11 services
├── portfolio.php          ← Filterable portfolio grid
├── pricing.php            ← Pricing plans + FAQ
├── contact.php            ← Contact page + form
├── thank-you.php          ← Form success page
├── .htaccess              ← URL rewriting + security headers
├── database.sql           ← MySQL schema + demo data
├── admin/
│   ├── login.php          ← Admin login (username: admin | password: Admin@1234)
│   ├── logout.php         ← Logout handler
│   ├── index.php          ← Leads dashboard (stats, table, filters, pagination)
│   └── view-lead.php      ← Lead detail + quick actions
├── includes/
│   ├── db.php             ← PDO database connection
│   ├── functions.php      ← Helper functions (sanitize, validate, etc.)
│   ├── header.php         ← Shared navigation header
│   └── footer.php         ← Shared footer + WhatsApp + Back-to-top
├── process/
│   └── contact.php        ← AJAX form handler (validates + saves to DB)
├── css/
│   ├── style.css          ← Main site stylesheet (premium design system)
│   └── admin.css          ← Admin panel stylesheet
└── js/
    ├── main.js            ← Navbar, scroll reveal, slider, form AJAX, FAQ
    └── admin.js           ← Admin panel interactions
```

---

## ⚙️ Setup Instructions

### 1. Database
1. Open **phpMyAdmin** or your MySQL client
2. Import `database.sql` — this creates:
   - `aspire_solution` database
   - `leads` table
   - `admin_users` table with a default admin account
   - 3 sample leads for demo

### 2. Database Credentials
Edit `includes/db.php`:
```php
define('DB_USER', 'root');   // Your MySQL username
define('DB_PASS', '');       // Your MySQL password
```

### 3. XAMPP / Local Server
- Place the entire `aspire solution` folder inside `C:/xampp/htdocs/`
- Access at: `http://localhost/aspire solution/`
- **OR** rename folder to `aspire` → `http://localhost/aspire/`

### 4. Admin Panel
- URL: `/admin/login.php`
- **Username:** `admin`
- **Password:** `Admin@1234`
- Change the password after first login!

---

## 🔐 Change Admin Password

Run this in PHP to generate a new bcrypt hash:
```php
<?php echo password_hash('YourNewPassword', PASSWORD_BCRYPT); ?>
```
Then update it in your database:
```sql
UPDATE admin_users SET password = 'new_hash_here' WHERE username = 'admin';
```

---

## 🌐 Live Server Deployment

1. Upload all files to your hosting public_html
2. Import `database.sql` into your live MySQL database
3. Update `includes/db.php` with live DB credentials
4. Uncomment HTTPS redirect in `.htaccess`
5. Update phone numbers and email in:
   - `includes/header.php`
   - `includes/footer.php`
   - `contact.php`
   - `index.php` (WhatsApp links)

### WhatsApp Number Format
Replace all instances of `923XXXXXXXXX` with your actual WhatsApp number in international format (no `+` sign):
- Pakistan example: `923001234567` for +92 300 1234567

---

## ✨ Features at a Glance

| Feature | Details |
|---|---|
| Pages | Home, About, Services, Portfolio, Pricing, Contact, Thank You |
| Admin Panel | Login, Leads Dashboard, Lead Detail, Status Update, Delete |
| Backend | PHP 7.4+, PDO, Secure Form Processing, Rate Limiting |
| Database | MySQL — leads table + admin_users table |
| Security | Honeypot spam protection, XSS sanitization, SQL injection prevention |
| SEO | Meta tags, OG tags, semantic HTML, structured headings |
| Performance | CSS compression ready, cache headers, minifiable JS/CSS |
| UI | Custom CSS with design tokens, scroll reveal animations, glassmorphism |
| Extras | WhatsApp floating button, back-to-top, sticky navbar, mobile menu |

---

## 🎨 Brand Colors

| Token | Hex | Usage |
|---|---|---|
| Primary Blue | `#0a57e8` | Buttons, links, accents |
| Navy | `#06112a` | Dark sections, footer |
| Accent Cyan | `#06b6d4` | Highlights, gradients |
| White | `#ffffff` | Backgrounds |
| Gray 100 | `#f4f6fb` | Section backgrounds |

---

## 📞 Contact Configuration

Update these values across the project:
- **Phone:** Replace `+92 XXX XXX XXXX` with actual number
- **WhatsApp:** Replace `923XXXXXXXXX` with actual WhatsApp number
- **Email:** Replace `info@aspiresolution.pk` if needed
- **Address:** Update city/address in footer and contact page

---

*Built with ❤️ for Aspire Solution Pakistan*
