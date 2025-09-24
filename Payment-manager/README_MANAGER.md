# Payment Manager

This is the central admin panel (Manager) to manage multiple Payment Modules (Modular).

---

## 📁 Folder Path Configuration

Make sure to update the following path inside `urlpath.php`:

```php
$base_path = '/new-testing-moduler'; // 👈 Update this with your actual folder path
```

**Example:**

If you're hosting at:  
`https://example.com/manager/`  
Then set:

```php
$base_path = '/manager';
```

---

## 🔗 Modular API URL

In the same file (`urlpath.php`), this line should point to your hosted modular panel:

```php
define('API_URL', 'https://your-modular-domain.com/');
```

**This is used to communicate with your modular instance.**

---

## 🧪 Example Live Usage:

- Manager URL: `https://yourdomain.com/new-testing-moduler/`
- Modular URL: `https://mastermindsenterprises.com/BD-N/`

---

## 📌 Notes:

- The manager panel should have access to the modular's URL.
- CORS must be allowed if cross-domain API calls are used.
- Stripe/PayPal credentials should be properly configured inside:  
  `/storage/paymentkeys.json`