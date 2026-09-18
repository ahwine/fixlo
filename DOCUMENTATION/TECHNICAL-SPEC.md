# Fixlo — Technical Specification

## 1. Stack

- Backend: Laravel
- Frontend: Blade
- Styling: Tailwind CSS
- Database: MySQL
- Build tool: Vite
- JavaScript: vanilla JS and/or Alpine.js only when needed
- Icons: Lucide or Heroicons SVG
- Map rendering: provider abstraction; MVP can use Leaflet with an OpenStreetMap tile source, subject to tile/provider usage rules

## 2. Architecture

Recommended structure:

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Public/
│   │   ├── Customer/
│   │   └── Admin/
│   ├── Requests/
│   └── Middleware/
├── Models/
├── Services/
│   ├── TroubleshootingService.php
│   ├── ServiceCenterService.php
│   ├── RepairSolutionService.php
│   └── CostEstimationService.php
└── Policies/

resources/views/
├── layouts/
├── components/
├── public/
├── customer/
└── admin/
```

## 3. Responsibility Rules

### Controller
- receive request;
- validate/authorize;
- call service/model;
- return view/redirect.

### Service
Business logic such as:
- evaluating troubleshooting answers;
- calculating likely causes;
- retrieving connected repair solutions;
- calculating nearby service centers.

### Model
- relationships;
- casts;
- scopes;
- persistence concerns.

### Blade
- presentation only;
- no complex diagnosis calculations;
- no direct database queries.

## 4. Troubleshooting Engine

Do not implement real AI diagnosis in MVP.

Use deterministic rule-based logic so results are explainable and testable.

Example:

```text
Question Q1:
"Does the laptop become very hot?"
Yes → +3 overheating
No  → +0 overheating

Question Q2:
"Is the fan very loud?"
Yes → +2 fan_issue
No  → +0 fan_issue
```

At the end:
- sort causes by score/priority;
- select configured diagnosis result(s);
- load related guides;
- load matching tools/parts;
- load brand service centers.

## 5. Service Center Location

### Location sources
MVP should support:
1. browser geolocation when user explicitly allows it;
2. manual location search/input;
3. predefined city/location selection.

The exact address of the user should not be stored unless there is a separate, explicit product requirement. Coordinates should be used only for nearby results.

### Distance
Use latitude/longitude to calculate distance. For an initial dataset, Haversine calculation is sufficient.

### Map provider abstraction
Create a service/interface so map rendering can be changed later without rewriting service-center business logic.

Example conceptual interface:

```php
interface MapProvider
{
    public function directionsUrl(float $lat, float $lng): string;
}
```

The browser-side map can consume a JSON endpoint containing:
- id;
- name;
- latitude;
- longitude;
- address;
- type;
- phone;
- distance.

## 6. Routes

Example public routes:

```text
GET  /
GET  /devices
GET  /devices/{device}
GET  /troubleshoot
GET  /troubleshoot/device/{device}
POST /troubleshoot/{flow}/answer
GET  /troubleshoot/{flow}/result
GET  /repair-guides
GET  /repair-guides/{guide}
GET  /service-centers
GET  /service-centers/{serviceCenter}
GET  /search
```

Authenticated:

```text
GET/POST account routes
POST /account/saved-guides
DELETE /account/saved-guides/{guide}
GET /account/repair-history
```

Admin:

```text
/admin/*
```

Use resource controllers where appropriate.

## 7. Validation

Use Form Request classes for non-trivial admin forms and public writes.

Examples:
- device create/update request;
- guide request;
- troubleshooting question request;
- service-center request.

## 8. Authorization

Admin CRUD must be protected with middleware/policies. Never rely on hiding a menu item.

## 9. Images

Store paths, not raw image blobs, in the database.

Recommended folders:

```text
storage/app/public/devices
storage/app/public/guides
storage/app/public/tools
storage/app/public/parts
storage/app/public/brands
```

## 10. Search

MVP:
- database LIKE search or simple full-text strategy.

Search target fields:
- device name;
- brand;
- model number;
- problem name;
- guide title;
- tool name;
- part name.

Do not introduce a third-party search engine until the product actually needs it.

## 11. Error States

Must handle:
- no matching troubleshooting result;
- no guide exists;
- no tools/parts listed;
- no service centers for the selected brand/location;
- denied browser location;
- invalid/expired flow session;
- unpublished content;
- missing image.

## 12. Seeders

Use seeders/factories for development data. Public pages must load records from the database.

## 13. Testing

Use feature tests for full user flows and unit tests for services such as troubleshooting scoring and distance calculation.
