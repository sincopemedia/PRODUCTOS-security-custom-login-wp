# 🔐 Custom WordPress Login Redirect

Redirect the default WordPress login page (`wp-login.php`) to a custom URL like `/login-secure`. This is a lightweight security enhancement through obscurity, ideal for reducing bot traffic.

---

## 🟠 What’s Inside

📁 `login-redirect.php`  
Contains the full PHP snippet. You can use it via a plugin like [WPCode Lite](https://wordpress.org/plugins/wpcode/) or paste it directly into your theme's `functions.php`.

---

## 🟡 Features

✨ Redirects all access to `wp-login.php` → your custom URL  
🔗 Rewrites all default login links to point to the new login path  
🚫 Optionally blocks direct access to `wp-login.php` with a 404  
🔧 Easy to manage using **WPCode Lite**

---

## 🔵 Installation Guide

1. 🔍 Open the file `login-redirect.php`
2. 🧩 Recommended: Install and activate [WPCode Lite](https://wordpress.org/plugins/wpcode/)
3. ➕ Add a new **PHP Snippet**
4. 📝 Paste the code and replace `'login-secure'` with your preferred custom path
5. ✅ Activate the snippet
6. 🔐 Access your login page at `yourdomain.com/login-secure/`

---

## 🟣 Notes & Warnings

⚠️ Avoid blocking `wp-login.php` if you use plugins that depend on it (e.g. membership or login security tools)  
🔐 This is **not a full security solution** – use alongside:
- Two-factor authentication
- Strong passwords
- Login attempt limiters

🧪 Always test on a staging site before pushing to production.

---

## 🟢 File Structure

