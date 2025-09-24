# Payment Modular Panel

This is a modular payment unit which can be connected with multiple Manager panels.

---

## 🔐 Login Credentials

Modular uses a secured login based on predefined access keys.  
Update your `auth.php` logic or input form based on the following example keys:

```json
{
  "admin": "SECUREDADMINME09",
  "user": "BDMELT26"
}
```

You can store these in a file like:

```php
// storage/authkeys.json
{
  "admin": "SECUREDADMINME09",
  "user": "BDMELT26"
}
```

---

## 🌐 Hosting & Access

Once deployed, your manager(s) must define this modular URL in their `urlpath.php` file like so:

```php
define('API_URL', 'https://yourdomain.com/path-to-this-modular/');
```

---

## 🧪 Live Example:

If Modular is hosted at:

```
https://mastermindsenterprises.com/BD-N/
```

Manager should use:

```php
define('API_URL', 'https://mastermindsenterprises.com/BD-N/');
```

---

## 🔄 Connected Features

- Generates Stripe/PayPal links
- Manages keys
- Sends callback data to Manager
- Admin/User-level login for controlling access

---

## ✅ To Do:

- Secure API endpoints via access tokens or headers
- Add webhook handler (optional)
- Add multi-manager access control (if scaling)