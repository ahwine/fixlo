<div align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="./public/images/fixlo-logo-white.svg" />
    <img src="./public/images/fixlo-logo.svg" alt="Fixlo" width="123" height="40" />
  </picture>

  <p>
    <strong>Repair smarter. Fix with confidence.</strong><br />
    An independent platform for device diagnostics and self-repair.
  </p>

  <p>
    <img src="./DOCUMENTATION/assets/icons/badge-laravel.svg" width="64" height="22" alt="Laravel" />
    <img src="./DOCUMENTATION/assets/icons/badge-php.svg" width="46" height="22" alt="PHP" />
    <img src="./DOCUMENTATION/assets/icons/badge-tailwind.svg" width="96" height="22" alt="Tailwind CSS" />
    <img src="./DOCUMENTATION/assets/icons/badge-mysql.svg" width="60" height="22" alt="MySQL" />
  </p>

  <p>
    <a href="#installation">Quick Start</a> &middot;
    <a href="./DOCUMENTATION/README.md">Documentation</a> &middot;
    <a href="https://github.com/ahwine/fixlo/issues">Report an Issue</a>
  </p>
</div>

<br />

<p align="center">
  <img src="./DOCUMENTATION/assets/screenshots/hero-preview.png" width="1200" height="588" alt="Fixlo homepage hero and device repair directory" />
</p>

---

### Overview

Repair instructions for consumer electronics are often fragmented across forum threads, long video teardowns, and incomplete blog posts. Device owners frequently open a housing without knowing which part failed, which driver bits are required, or whether a swollen battery makes home disassembly unsafe.

Fixlo organizes device diagnostics and repair documentation in a structured web platform. Users can look up hardware by model number across phones, tablets, laptops, desktop PCs, Macs, and consoles, run deterministic symptom checks before loosening a screw, follow numbered teardown procedures with tool and spare-part checklists, or locate verified official and authorized service centers when a repair calls for professional equipment.

---

### Features

<table width="100%">
  <tr>
    <td width="50%" valign="top">
      <p>
        <img src="./DOCUMENTATION/assets/icons/feat-catalog.svg" width="18" height="18" alt="" align="absmiddle" /> &nbsp;<strong>Device Catalog</strong><br />
        <sub>Browse phones, tablets, laptops, PCs, Macs, and consoles with model specifications and component repairability scores.</sub>
      </p>
      <p>
        <img src="./DOCUMENTATION/assets/icons/feat-guides.svg" width="18" height="18" alt="" align="absmiddle" /> &nbsp;<strong>Repair Guides</strong><br />
        <sub>Follow numbered procedures with preparation steps, safety warnings, progress tracking, and community submissions.</sub>
      </p>
      <p>
        <img src="./DOCUMENTATION/assets/icons/feat-tools.svg" width="18" height="18" alt="" align="absmiddle" /> &nbsp;<strong>Repair Tools</strong><br />
        <sub>Review required precision drivers, pry tools, ESD protection, and replacement part specifications before starting.</sub>
      </p>
    </td>
    <td width="50%" valign="top">
      <p>
        <img src="./DOCUMENTATION/assets/icons/feat-diagnostics.svg" width="18" height="18" alt="" align="absmiddle" /> &nbsp;<strong>Interactive Diagnostics</strong><br />
        <sub>Step through weighted symptom questionnaires to identify probable causes, risk boundaries, and repair options.</sub>
      </p>
      <p>
        <img src="./DOCUMENTATION/assets/icons/feat-locator.svg" width="18" height="18" alt="" align="absmiddle" /> &nbsp;<strong>Service Center Locator</strong><br />
        <sub>Filter verified official and authorized service centers by brand, city, and Haversine distance on an interactive map.</sub>
      </p>
      <p>
        <img src="./DOCUMENTATION/assets/icons/feat-admin.svg" width="18" height="18" alt="" align="absmiddle" /> &nbsp;<strong>Admin Dashboard</strong><br />
        <sub>Manage device catalogs, diagnostic decision flows, community guide moderation queues, and service center records.</sub>
      </p>
    </td>
  </tr>
</table>

---

### Screenshots

<table width="100%">
  <tr>
    <td width="50%" align="center" valign="top">
      <img src="./DOCUMENTATION/assets/screenshots/homepage.png" width="680" height="425" alt="Fixlo homepage device catalog and diagnostic modules" /><br />
      <sub>Homepage</sub>
    </td>
    <td width="50%" align="center" valign="top">
      <img src="./DOCUMENTATION/assets/screenshots/repair-guides.png" width="680" height="425" alt="Fixlo step-by-step iPhone 13 battery replacement guide" /><br />
      <sub>Repair Guides</sub>
    </td>
  </tr>
</table>

<table width="100%">
  <tr>
    <td width="50%" align="center" valign="top">
      <img src="./DOCUMENTATION/assets/screenshots/diagnostics.png" width="680" height="425" alt="Fixlo interactive symptom diagnostic questionnaire" /><br />
      <sub>Diagnostics</sub>
    </td>
    <td width="50%" align="center" valign="top">
      <img src="./DOCUMENTATION/assets/screenshots/admin-dashboard.png" width="680" height="425" alt="Fixlo admin dashboard with device metrics and category charts" /><br />
      <sub>Admin Dashboard</sub>
    </td>
  </tr>
</table>

---

### Tech Stack

<table>
  <tr>
    <td align="center" width="108">
      <img src="./DOCUMENTATION/assets/icons/stack-laravel.svg" width="40" height="40" alt="Laravel" /><br />
      <sub>Laravel</sub>
    </td>
    <td align="center" width="108">
      <img src="./DOCUMENTATION/assets/icons/stack-php.svg" width="40" height="40" alt="PHP" /><br />
      <sub>PHP</sub>
    </td>
    <td align="center" width="108">
      <img src="./DOCUMENTATION/assets/icons/stack-tailwind.svg" width="40" height="40" alt="Tailwind CSS" /><br />
      <sub>Tailwind&nbsp;CSS</sub>
    </td>
    <td align="center" width="108">
      <img src="./DOCUMENTATION/assets/icons/stack-mysql.svg" width="40" height="40" alt="MySQL" /><br />
      <sub>MySQL</sub>
    </td>
  </tr>
</table>

---

### Installation

Requires PHP 8.3+ (with `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, and `fileinfo` enabled), Composer, Node.js 20+ with npm, and MySQL or MariaDB.

```bash
git clone https://github.com/ahwine/fixlo.git
cd fixlo
composer install
npm install
cp .env.example .env
php artisan key:generate

# Create a MySQL database named `fixlo` and set DB_* credentials in .env, then run:
php artisan migrate --seed
php artisan storage:link
npm run build

# Start the application (run `npm run dev` in a second terminal during active frontend work)
php artisan serve
```

Default seeded accounts for local testing: `admin@fixlo.test` (administrator) and `user@fixlo.test` (standard user), both with password `password`.

---

### License

This repository is published strictly for personal reference and study. Commercial or company use, resale, redistribution, and submission as an academic or coursework project are not permitted without written permission from the author. See [LICENSE](./LICENSE) for full terms.
