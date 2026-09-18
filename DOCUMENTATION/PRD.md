# FIXLO — Product Requirements Document (PRD)

## 1. Product Overview

### Product name
**Fixlo**

### Working tagline
**Understand. Diagnose. Repair.**

### One-sentence definition
Fixlo is a web platform that helps people understand electronic-device problems through guided troubleshooting, view relevant repair instructions and required tools/parts, and find nearby official or authorized brand service centers when they need professional help.

### Product positioning
Fixlo sits between a repair knowledge base and a troubleshooting assistant. Its main value is not only showing a repair article, but guiding a user from an unclear symptom to useful, actionable information.

### Core problem
Device owners often know that a device is “broken” but do not know:
- what the likely cause is;
- which component may be involved;
- whether there is a documented repair guide;
- which tools or parts are needed;
- where an official/authorized service center is located.

Existing repair-content websites can make users search for the correct guide manually. Fixlo makes the discovery path more structured.

## 2. Product Goal

Make the first response to “my electronic device has a problem” more useful by connecting:

**Symptom → Guided Questions → Possible Causes → Repair Guide & Solutions → Service Center Locator**

## 3. Target Users

### Primary
General electronic-device owners who want to understand or solve common device problems.

### Secondary
- students learning basic hardware repair;
- university students;
- gamers;
- beginner DIY repairers;
- users comparing DIY repair with getting professional help.

## 4. Product Principles

1. **Inform, do not decide for the user.**
2. **Troubleshooting is guided, not a black-box AI diagnosis.**
3. **Content must be structured and traceable to database records.**
4. **Repair Guide, Tools, Parts, and Service Center information are connected as one solution experience.**
5. **Safety warnings are shown before risky steps.**
6. **Official/authorized service-center status must be verified and stored with source metadata.**

## 5. Core User Journey

```text
Home
  ↓
Select/Search Device
  ↓
Select Problem / Symptom
  ↓
Troubleshooting
  ↓
Diagnosis Result
  ↓
Repair Guide & Solutions
  ├─ Repair Guide
  ├─ Tools
  ├─ Parts
  └─ Service Center Locator (bottom section)
```

## 6. Core Features

### F1 — Device Explorer
Users can browse and search devices by category, brand, and model.

### F2 — Smart Troubleshooting
A rule-based question flow asks users questions about their symptom and maps answers to one or more likely causes.

### F3 — Diagnosis Result
Shows possible causes, affected components, severity/risk information, estimated repair time/cost, and related solutions.

### F4 — Repair Guide & Solutions
A single page combines the relevant repair guide, tools, parts, warnings, steps, and a service-center locator section at the bottom.

### F5 — Service Center Locator
Users can search/filter official or authorized service centers and view them on a map with distance, address, opening hours, contact information, verification metadata, and directions.

### F6 — Search & Filters
Global search for devices, problems, guides, tools, parts, and service centers, with context-aware filters.

### F7 — Saved Guides
Authenticated users can save useful repair guides.

### F8 — Repair History
Authenticated users can record or review repair/troubleshooting sessions.

### F9 — Admin CMS
Admin can manage all core content and troubleshooting flows.

## 7. Feature Requirements

### 7.1 Device Explorer
Must support:
- categories;
- brands;
- models;
- device image;
- basic specifications;
- common problems;
- related guides;
- repairability information.

### 7.2 Troubleshooting
Must support:
- device selection;
- problem/symptom selection;
- question ordering;
- answer options;
- conditional next questions;
- result weighting or rule mapping;
- multiple possible causes;
- restart flow;
- back navigation without corrupting state;
- final result storage when the user is logged in.

### 7.3 Diagnosis
Must display:
- symptom/problem;
- likely causes ranked by rule score or priority;
- affected components;
- severity;
- estimated time;
- estimated cost range when data exists;
- related repair guides;
- related service-center brand.

### 7.4 Repair Guide & Solutions
Must display on one page:
- guide summary;
- difficulty;
- estimated time;
- risk level;
- prerequisites;
- warnings;
- tools;
- parts;
- numbered steps;
- step images;
- completion/progress state;
- related service centers near the end.

### 7.5 Service Center Locator
Must support:
- brand filtering;
- city/location search;
- map view;
- service-center list view;
- nearest-first sorting when coordinates are available;
- official/authorized status;
- address;
- phone;
- opening hours;
- supported services/devices;
- directions link;
- last verification date/source.

### 7.6 User Account
Must support:
- registration;
- login/logout;
- profile;
- saved guides;
- repair history.

### 7.7 Admin
Must support CRUD and authorization for:
- device categories;
- brands;
- devices/models;
- problems;
- troubleshooting flows;
- questions;
- options/answers;
- troubleshooting results/causes;
- repair guides;
- guide steps;
- tools;
- parts;
- service centers;
- repairability data;
- users.

## 8. Functional Requirements

| ID | Requirement | Priority |
|---|---|---|
| FR-01 | User can browse device categories | Must |
| FR-02 | User can search for a device | Must |
| FR-03 | User can select a problem/symptom | Must |
| FR-04 | User can answer troubleshooting questions | Must |
| FR-05 | Answers determine next question/result | Must |
| FR-06 | System shows diagnosis results | Must |
| FR-07 | Diagnosis links to relevant guides | Must |
| FR-08 | Guide shows tools and parts in same page | Must |
| FR-09 | Guide page shows service-center locator section at bottom | Must |
| FR-10 | User can view service centers on a map | Must |
| FR-11 | User can open directions to a service center | Must |
| FR-12 | User can save guides | Should |
| FR-13 | User can view repair history | Should |
| FR-14 | Admin can CRUD all content | Must |
| FR-15 | Admin-only routes are protected | Must |
| FR-16 | Service-center records contain verification metadata | Must |
| FR-17 | User can restart troubleshooting | Should |
| FR-18 | User can filter/sort nearby service centers | Should |

## 9. Non-Functional Requirements

### Performance
- Main pages should render quickly on a normal Indonesian mobile connection.
- Images should be optimized and lazy-loaded where appropriate.
- Avoid unnecessary JavaScript.

### Security
- Validate all incoming data.
- Use authorization for admin operations.
- Protect forms with CSRF.
- Escape output by default.
- Avoid exposing administrative endpoints without authorization.

### Accessibility
- Semantic headings.
- Keyboard-accessible controls.
- Visible focus states.
- Sufficient text contrast.
- Icon-only controls include accessible labels.
- Map information must also be available as a text list.

### Responsiveness
Required breakpoints:
- mobile;
- tablet;
- desktop.

## 10. Out of Scope

The first version will not include:
- technician marketplace;
- technician booking/dispatch;
- online payment;
- ecommerce checkout;
- repair shop marketplace;
- live chat;
- real-time technician tracking;
- ratings/ranking of technicians;
- real AI/LLM diagnosis;
- mobile app;
- automatic web scraping of service-center websites.

## 11. Success Criteria

The MVP is considered successful when a user can:
1. choose a device;
2. select a problem;
3. complete a troubleshooting flow;
4. receive a diagnosis summary;
5. open one connected Repair Guide & Solutions page;
6. see tools and parts required for that repair;
7. scroll to the service-center map at the bottom;
8. find a nearby authorized service center;
9. open directions.

## 12. MVP vs Future

### MVP
- device database;
- problems;
- rule-based troubleshooting;
- diagnosis;
- repair guides;
- tools/parts relations;
- service centers/map;
- authentication;
- saved guides;
- repair history;
- admin CRUD.

### Future
- community-contributed guides;
- guide comments;
- richer repairability scoring;
- service-center verification workflow;
- multilingual content;
- advanced analytics;
- provider/API integrations for verified service-center data.
