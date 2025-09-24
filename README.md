# 💳 MAZANIA PayHub (Payment Integration System)

This repository contains two main modules:

1. **Payment-manager**: Handles admin functionality, key management, and payment link generation (Stripe/PayPal).
2. **Payment-moduler**: Acts as a modular service to connect with one or multiple managers for payment initialization, webhook handling, and key configuration.

---

## 📁 Folder Structure

```
/Payment-manager      -> Admin Panel for managing keys, links, etc.
/Payment-moduler      -> Modular API for initializing payments and handling callbacks
```

---

## 📦 Deployment Docs

See `DEPLOYMENT.md` for setup and environment configuration.

---

## 🔐 Security Note

- Make sure `/storage/` folders are not publicly accessible.
- Use HTTPS in production.
- Rotate keys periodically.
