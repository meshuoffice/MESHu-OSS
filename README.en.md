<p align="right">
  🌐 <a href="./README.md">日本語</a> | <strong>English</strong>
</p>

# MESHu (Open-Source B2B Transaction Platform)

<p align="center">
  <strong>No single vendor owns, locks in, or peeks at your transaction data.</strong><br>
  <strong>An open-source, neutral B2B order &amp; transaction platform designed as shared digital infrastructure.</strong>
</p>

<p align="center">
  <a href="https://www.gnu.org/licenses/agpl-3.0"><img src="https://img.shields.io/badge/License-AGPL_v3-blue.svg" alt="License: AGPL v3"></a>
  <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php" alt="PHP Version"></a>
  <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel" alt="Laravel Version"></a>
  <a href="https://www.postgresql.org/"><img src="https://img.shields.io/badge/PostgreSQL-16%2B-336791?logo=postgresql" alt="PostgreSQL"></a>
</p>

<p align="center">
  <a href="#-live-demo-35-min">Live Demo</a> •
  <a href="#-the-meshu-philosophy">Philosophy</a> •
  <a href="#-key-features">Features</a> •
  <a href="#-quick-start-docker">Quick Start</a> •
  <a href="#-commitment-to-security">Security</a> •
  <a href="#-call-for-partners">Partners</a> •
  <a href="./docs/README.md">Docs (JP)</a> •
  <a href="https://meshu.org">Website</a> •
  <a href="https://x.com/meshu_org">Official 𝕏 (@meshu_org)</a>
</p>

---

## 🎬 Live Demo (3.5 min)

Watch how a Buyer and a Seller complete the entire B2B workflow—**Request for Quotation (RFQ) → Quotation → Purchase Order → Order Acceptance**—on a single shared ledger, with **zero pre-registered product masters** and **zero manual re-entry**. *(Japanese narration with clear on-screen UI walkthrough)*

[![MESHu Live Demo - Zero-FAX Open-Source B2B Ordering](https://img.youtube.com/vi/cbzC-S_i_7c/maxresdefault.jpg)](https://www.youtube.com/watch?v=cbzC-S_i_7c)

▶ **[Watch the 3m 28s Live Demo on YouTube](https://www.youtube.com/watch?v=cbzC-S_i_7c)**

---

## 💡 The MESHu Philosophy

### 1. Neutral by Design — No Vendor Lock-In, No Data Monopoly
Inter-company transaction data (quotations, unit prices, order histories, and negotiations) is among the most sensitive assets of any business.
Traditional commercial B2B SaaS platforms inevitably create structural conflicts of interest: charging buyers while forcing suppliers in, taking transaction fees, raising subscription prices, or locking companies into proprietary clouds.

MESHu rejects vendor-controlled silos and aims to serve as an **open, neutral digital public road (shared infrastructure)**—like email (SMTP) for B2B ordering.

### 2. Toward Non-Profit Technical Consortium Governance
MESHu is designed to transition into governance by a **neutral, non-profit technical consortium** jointly overseen by participating companies and industry associations (which is why the project uses the `.org` domain).
No single for-profit entity can arbitrarily change the rules, monetize transaction data, or shut down the ecosystem.

### 3. Transparency First — Reinvesting Into Security & Reliability
MESHu is not built to maximize shareholder dividends.
Its source code is fully open under **AGPL-3.0**, ensuring complete transparency. Any operational surplus is intended to be reinvested directly into **security and resilience** (multi-layer WAF, third-party penetration testing, tamper-evident audit logs, encryption, and disaster recovery).

---

## 🌟 Key Features

- 🤝 **Company Links**: Search participating companies, send/approve connection requests, and assign granular per-staff access permissions.
- 📑 **Shared-Ledger Transactions**: End-to-end workflow covering RFQ, Quotation, Purchase Order, and Order Acceptance—supporting free-text items (no master setup required), tax & rounding rules, Japanese Qualified Invoice compliance, and A4 browser printing.
- 💬 **B2B Direct Chat**: Real-time 1-on-1 company messaging with file attachments (up to 20MB), read receipts, and strict assignee-scoped email notifications.
- 📢 **Notices & Announcements**: Administrative notices, partner-to-partner operational updates, and internal announcements.
- 📚 **Built-in Manual & Help**: Operation manuals, FAQs, and data-safe company offboarding workflows.
- 🏢 **Multi-Tenant Company Auth**: Dedicated company login URLs (`/{url_code}/login`) and SHA-256 hashed password reset tokens.

---

## 🚀 Quick Start (Docker)

Spin up a local development/demo environment in minutes with Docker:

```bash
# 1. Clone the repository
git clone https://github.com/meshuoffice/MESHu-OSS.git
cd MESHu-OSS

# 2. Configure environment variables
cp src/.env.example src/.env

# 3. Build and start containers (Nginx, PHP 8.2, PostgreSQL 16, Mailpit)
docker compose up -d

# 4. Install dependencies & generate application key
docker exec meshu-laravel-app composer install
docker exec meshu-laravel-app php artisan key:generate

# 5. Run migrations & seed demo data (Buyer, Seller, and verified badge)
docker exec meshu-laravel-app php artisan migrate --seed

# 6. Set storage permissions (for cache & sessions)
docker exec meshu-laravel-app mkdir -p storage/framework/cache/data storage/framework/views storage/framework/sessions storage/logs bootstrap/cache
docker exec meshu-laravel-app chmod -R 777 storage bootstrap/cache

# 7. Open in your browser
# - Web Portal: http://localhost:8080
# - Mailpit (Email Testing): http://localhost:8025
```

### 🔑 Pre-Seeded Demo Accounts

Running `php artisan migrate --seed` creates two pre-linked companies so you can immediately test quotations, orders, and chat between a buyer and a seller:

| Role | Company Name | Login URL | Email (ID) | Password | Notes |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Buyer** | Sample Trading Co., Ltd. | [http://localhost:8080/sample-buyer/login](http://localhost:8080/sample-buyer/login) | `admin@buyer.example.com` | `Secret1234!` | Buyer Admin (Ordering side) |
| **Seller** | Test Sales Co., Ltd. | [http://localhost:8080/sample-seller/login](http://localhost:8080/sample-seller/login) | `admin@seller.example.com` | `Secret1234!` | Seller Admin (**MESHu Verified Badge**) |

---

## 🛡️ Commitment to Security

- **Database Integrity**: PostgreSQL 16+ ACID transactions, custom ENUM types, CHECK constraints, and isolated binary storage (`BYTEA`).
- **Strong Cryptography**: Argon2id / BCRYPT password hashing and SHA-256 hashed password reset tokens.
- **Strict Access Isolation**: Granular access control via `is_all_assigned` and `user_assigned_links` to block unauthorized cross-partner viewing.
- **Automated Test Suite**: Protected by 140+ Feature & Unit tests (runnable anytime via `php artisan test`).

---

## 🤝 Call for Partners

We welcome companies, industry associations, and open-source contributors who share the vision of **neutral, open B2B commerce**:

1. **Proof of Concept (PoC) Participants**: Businesses willing to pilot MESHu with real trading partners and share practical field feedback.
2. **Consortium Co-Founders**: Organizations interested in supporting neutral, non-profit governance.
3. **Open-Source Contributors**: Engineers interested in security hardening, feature enhancements, internationalization (i18n), or documentation.

Reach out via GitHub Issues / Discussions, Official 𝕏 ([@meshu_org](https://x.com/meshu_org)), or the contact form at [meshu.org](https://meshu.org).

---

## 📖 Documentation

Detailed architecture and design documents are available in [`docs/`](./docs/README.md) *(currently in Japanese)*:

- [System Architecture Overview](./docs/architecture/01_system_overview.md)
- [Database Schema & ER Diagram](./docs/database/01_schema_and_er.md)
- [OSS Distribution & Private Module Separation Guide](./docs/architecture/02_oss_distribution_guide.md)
- [Feature Specifications](./docs/specs/)

---

## 📜 License

This software is open-sourced under the [GNU Affero General Public License v3 (AGPL-3.0)](LICENSE).
