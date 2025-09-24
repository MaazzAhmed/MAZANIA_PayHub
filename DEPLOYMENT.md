
# 🚀 Deployment Guide: Payment System (Manager + Modular)

This document will guide you to properly deploy, configure, and secure the **Payment Integration System**, including both the `Payment-manager` and `Payment-moduler` components.

---

## 🔧 Requirements

- PHP 8.0+
- Apache/Nginx web server
- Composer (for vendor libraries)
- `cURL` enabled on the server
- Stripe and PayPal developer credentials (test/live)

---

## 📁 Recommended Folder Structure

```
/your-root/
├── Payment-manager/
│   ├── assets/
│   ├── public/
│   └── storage/
│       ├── checkout_sessions/
│       ├── rate_limits/
│       ├── allowed_urls.json
│       ├── debug.log
│       ├── payment_links.json
│       ├── paymentkeys.json
│       ├── paymentrequestlog.json
│       ├── payments.json
│       ├── short_urls.json
│       └── sync_status.json
│
├── Payment-moduler/
│   └── ...
│
├── README.md
└── DEPLOYMENT.md
```

---

## ⚙️ Step-by-Step Deployment Instructions

### 1. Upload to Hosting

- Upload both `Payment-manager/` and `Payment-moduler/` folders.
- Place them following the above directory structure.
- Root folder should include `DEPLOYMENT.md` and optionally a `README.md`.

---

### 2. File & Folder Permissions

- Ensure the `/storage/` folders inside both `Payment-manager/` and `Payment-moduler/` are writable (`chmod 755` or `chmod 777`).
- These files must also be writable (if present):
  - `paymentkeys.json`
  - `payment_links.json`
  - `paymentrequestlog.json`
  - `payments.json`
  - `sync_status.json`
  - `debug.log`

---

### 3. Clean Sensitive Data (Important 🔐)

Before pushing to production or committing to version control, **manually clear** the content of these files in `Payment-manager/storage/`:

- `allowed_urls.json`
- `payment_links.json`
- `paymentkeys.json` ✅ *(Keys will be added via UI)*
- `paymentrequestlog.json`
- `payments.json`
- `short_urls.json`
- `sync_status.json`

Replace contents with:

```json
[]
```
or

```json
{}
```

❗ Do **not delete** the files — just clear their contents.

---

### 4. Add API Keys via Manager UI

After deployment, go to your **manager panel**, then:

- Open **"Payment Keys"** section.
- Add your live/test credentials:
  - Stripe Secret Key
  - PayPal Client ID & Secret

These will be securely saved to `paymentkeys.json`.

---

### 5. Configure URL Paths

Update the following file in both modules to correctly reflect your domain and folder paths.

#### In `Payment-manager/urlpath.php`:

```php
$base_path = '/Payment-manager'; 
define('API_URL', 'https://yourdomain.com/Payment-moduler/');
```

#### In `Payment-moduler/urlpath.php`:

```php
$base_path = '/Payment-moduler'; 
define('MANAGER_URL', 'https://yourdomain.com/Payment-manager/');
```

---

### 🧪 Testing

Once deployed:

1. Test Stripe integration using test cards.
2. Test PayPal payments in sandbox mode.
3. Trigger Stripe webhooks and verify logs.
4. Check that sessions and logs are created in `storage/`.

---

### ✅ Final Production Checklist

- [ ] HTTPS enabled
- [ ] Stripe switched to live keys
- [ ] PayPal switched to live mode
- [ ] All sensitive files cleaned (as per step 3)
- [ ] Directory listing disabled on `/storage/`
- [ ] UI verified (PayPal, Stripe, Logs, Filters, Keys)

---

🎉 Your payment system is now fully deployed and production-ready!
