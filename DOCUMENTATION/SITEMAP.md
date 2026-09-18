# Fixlo — Sitemap

## Public Navigation

```text
/
├── Home
├── Devices
│   ├── /devices
│   ├── /devices/{category}
│   ├── /devices/{brand}
│   └── /devices/{device}
├── Troubleshoot
│   ├── /troubleshoot
│   ├── /troubleshoot/device/{device}
│   ├── /troubleshoot/{flow}
│   └── /troubleshoot/{flow}/result
├── Repair Guides
│   ├── /repair-guides
│   └── /repair-guides/{guide}
├── Tools
│   ├── /tools
│   └── /tools/{tool}
├── Parts
│   ├── /parts
│   └── /parts/{part}
├── Service Centers
│   ├── /service-centers
│   └── /service-centers/{serviceCenter}
├── Search
│   └── /search?q=...
├── Login
├── Register
└── Account
    ├── /account
    ├── /account/saved-guides
    ├── /account/repair-history
    └── /account/profile
```

## Main solution page

The preferred connected experience is:

`/repair-guides/{guide}`

with sections:
1. diagnosis/problem context;
2. guide summary;
3. tools;
4. parts;
5. steps;
6. warnings;
7. related guides;
8. service-center locator at the bottom.

A troubleshooting result can deep-link into this page while preserving the diagnosis context.

## Admin Sitemap

```text
/admin
├── Dashboard
├── Devices
│   ├── Categories
│   ├── Brands
│   └── Models
├── Problems
├── Troubleshooting
│   ├── Flows
│   ├── Questions
│   ├── Options
│   └── Results / Causes
├── Repair Guides
│   ├── Guides
│   └── Steps
├── Tools
├── Parts
├── Service Centers
├── Repairability
└── Users
```
