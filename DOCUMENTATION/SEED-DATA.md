# Fixlo — Seed Data Plan

## Purpose

Provide enough realistic development content so every major UI state can be tested.

## Suggested MVP quantity

- 6 device categories;
- 8–12 brands;
- 25–40 devices;
- 30–50 common problems;
- 20–30 troubleshooting flows;
- 100–200 troubleshooting questions/options combined;
- 30–50 repair guides;
- 20–30 tools;
- 25–40 parts;
- 20–40 service centers;
- repairability component records for key devices.

## Device categories

Suggested:
- Smartphone;
- Laptop;
- PC;
- Tablet;
- Game Console;
- Camera.

Possible later additions:
- Printer;
- Router;
- Smartwatch;
- Earbuds.

## Example device set

Use a mix of common models across multiple brands. Keep seed data clearly labeled as demonstration content unless it has been verified as factual production data.

## Example troubleshooting flows

### Laptop
- overheating;
- battery drains quickly;
- laptop does not turn on;
- fan becomes very loud;
- Wi-Fi not working.

### Smartphone
- battery drains quickly;
- phone overheating;
- not charging;
- screen not responding;
- phone randomly restarts.

### Game console
- console overheating;
- controller not connecting;
- console not displaying video;
- storage error.

## Example service-center data

Do not invent “official” status for demo records. Use a field/source such as:

```text
verification_source = demo seed data
verified_at = NULL
```

and render them as demonstration records in development, not verified production centers.
