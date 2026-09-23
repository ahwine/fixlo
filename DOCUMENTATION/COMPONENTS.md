# Fixlo — Component Specification

## Layout components

### `<x-navbar>`
- logo;
- primary navigation;
- search entry;
- account menu;
- mobile menu.

### `<x-footer>`
- brand;
- navigation;
- legal/info links;
- source/disclaimer where applicable.

### `<x-container>`
Shared max-width and horizontal padding.

## Content components

### DeviceCard
Props:
- device;
- image;
- brand;
- category;
- problem_count optional.

### GuideCard
Props:
- guide;
- difficulty;
- time;
- risk.

### ToolCard / PartCard
Show purpose and relation to the repair.

### DifficultyBadge / RiskBadge / VerificationBadge
Small, consistent status components.

### Breadcrumbs
Context-aware, accessible.

## Troubleshooting components

### TroubleshootingProgress
- current step;
- total step when determinable;
- progress percentage.

### QuestionOption
- large clickable area;
- selected state;
- keyboard support.

### DiagnosisCause
- cause title;
- explanation;
- related component;
- priority.

## Repair components

### GuideMeta
Shows:
- difficulty;
- estimated time;
- risk.

### WarningBox
Reserved for safety/important prerequisite information.

### GuideStep
Shows:
- step number;
- title;
- content;
- image;
- warning.

### ToolsList
Required/optional tool distinction.

### PartsList
Required/optional part distinction.

### ServiceCenterSection
Dedicated lower-page section.

### ServiceCenterMap
Provider-agnostic wrapper around the selected map implementation.

### ServiceCenterCard
Shows:
- name;
- type;
- distance;
- city/address;
- hours;
- phone;
- directions.

## Form components

### SearchInput
Supports query and clear action.

### SelectField
Reusable label/error/help layout.

### AdminDataTable
For CRUD screens only. Avoid using tables on public-facing content pages unless truly useful.

## Component rules

- Components should be reusable and data-driven.
- Blade components should not contain business logic that belongs in services/controllers.
- Do not repeat identical Tailwind blocks across multiple pages when a shared component is appropriate.
