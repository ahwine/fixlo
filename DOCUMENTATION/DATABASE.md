# Fixlo — Database Design

## 1. General Principles

- Use relational MySQL tables.
- Use foreign keys for relationships.
- Use normalized tables for reusable content.
- Keep device, guide, tool, part, troubleshooting, and service-center data separate.
- Do not store arrays/JSON for core relationships when a relational table is more appropriate.
- Add `created_at` and `updated_at` to mutable content tables.

## 2. Core Tables

### users
- id PK
- name
- email UNIQUE
- password
- role (`user`/`admin`)
- created_at
- updated_at

### device_categories
- id PK
- name
- slug UNIQUE
- description NULL
- image NULL
- is_active
- timestamps

### brands
- id PK
- name
- slug UNIQUE
- logo NULL
- website_url NULL
- is_active
- timestamps

### devices
- id PK
- device_category_id FK
- brand_id FK
- name
- slug UNIQUE
- model_number NULL
- release_year NULL
- description NULL
- image NULL
- specifications TEXT/JSON where appropriate
- is_active
- timestamps

### problems
- id PK
- device_category_id FK NULL
- name
- slug UNIQUE
- short_description NULL
- severity_default NULL
- is_active
- timestamps

### device_problems
- id PK
- device_id FK
- problem_id FK
- aliases NULL
- is_active
- UNIQUE(device_id, problem_id)
- timestamps

## 3. Repair Content

### repair_guides
- id PK
- device_id FK NULL
- problem_id FK NULL
- title
- slug UNIQUE
- summary
- difficulty (`easy`, `moderate`, `advanced`)
- estimated_minutes NULL
- risk_level (`low`, `medium`, `high`)
- prerequisites NULL
- warnings NULL
- status (`draft`, `published`, `archived`)
- timestamps

### guide_steps
- id PK
- repair_guide_id FK
- step_number
- title
- content
- image NULL
- warning NULL
- timestamps

### tools
- id PK
- name
- slug UNIQUE
- description NULL
- image NULL
- is_active
- timestamps

### guide_tools
- repair_guide_id FK
- tool_id FK
- quantity NULL
- required BOOLEAN
- notes NULL
- PRIMARY/UNIQUE key on both IDs

### parts
- id PK
- name
- slug UNIQUE
- description NULL
- image NULL
- is_active
- timestamps

### guide_parts
- repair_guide_id FK
- part_id FK
- quantity NULL
- required BOOLEAN
- notes NULL
- PRIMARY/UNIQUE key on both IDs

## 4. Troubleshooting Engine

### troubleshooting_flows
- id PK
- device_category_id FK NULL
- device_id FK NULL
- problem_id FK
- name
- slug UNIQUE
- description NULL
- status (`draft`, `published`)
- timestamps

### troubleshooting_questions
- id PK
- troubleshooting_flow_id FK
- question_text
- question_type (`single_choice`, `yes_no`)
- order_index
- is_required
- timestamps

### troubleshooting_options
- id PK
- troubleshooting_question_id FK
- label
- value
- next_question_id FK NULL
- weight JSON/TEXT NULL
- timestamps

`weight` can map answer effects to result causes. Example concept:

```json
{
  "overheating": 3,
  "fan_issue": 1
}
```

If the project wants a simpler schema, use a dedicated answer-result pivot instead.

### troubleshooting_results
- id PK
- troubleshooting_flow_id FK
- name
- slug
- summary
- severity NULL
- estimated_minutes NULL
- estimated_cost_min NULL
- estimated_cost_max NULL
- repairability_score NULL
- affected_component NULL
- timestamps

### troubleshooting_result_causes
- troubleshooting_result_id FK
- cause_name or cause_id FK if a reusable cause table is introduced
- probability/priority NULL
- description NULL

### troubleshooting_result_guides
- troubleshooting_result_id FK
- repair_guide_id FK
- priority
- PRIMARY/UNIQUE composite key

## 5. Service Center

### service_centers
- id PK
- brand_id FK
- name
- type (`official`, `authorized`)
- address
- city
- province NULL
- postal_code NULL
- latitude DECIMAL(10,7)
- longitude DECIMAL(10,7)
- phone NULL
- website_url NULL
- opening_hours TEXT/JSON NULL
- supported_services NULL
- verification_source NULL
- verified_at NULL
- is_active
- timestamps

Important: `type` must only be shown as official/authorized when the record has a trustworthy verification source. Do not let ordinary repair shops be mislabeled.

### device_service_center (optional)
Use this only when specific device/model support matters beyond brand-level filtering.
- device_id FK
- service_center_id FK
- notes NULL
- PRIMARY/UNIQUE composite key

## 6. User Tables

### saved_guides
- id PK
- user_id FK
- repair_guide_id FK
- created_at
- UNIQUE(user_id, repair_guide_id)

### repair_histories
- id PK
- user_id FK
- device_id FK NULL
- problem_id FK NULL
- repair_guide_id FK NULL
- troubleshooting_result_id FK NULL
- status (`started`, `completed`, `saved`)
- notes NULL
- completed_at NULL
- timestamps

## 7. Repairability

### repairability_scores
- id PK
- device_id FK
- component_name
- score DECIMAL(3,1)
- reason NULL
- timestamps

Optionally store an overall device score in `devices` or a separate aggregate table. Prefer calculating the overall value from components when practical.

## 8. Relationships

```text
DeviceCategory 1 ─── N Devices
Brand          1 ─── N Devices
Device         N ─── N Problems
Device         1 ─── N RepairGuides
Problem        1 ─── N RepairGuides
RepairGuide    1 ─── N GuideSteps
RepairGuide    N ─── N Tools
RepairGuide    N ─── N Parts
Problem        1 ─── N TroubleshootingFlows
Flow           1 ─── N Questions
Question       1 ─── N Options
Flow           1 ─── N Results
Result         N ─── N RepairGuides
Brand          1 ─── N ServiceCenters
Device         N ─── N ServiceCenters (optional)
User           N ─── N RepairGuides (saved_guides)
User           1 ─── N RepairHistories
```

## 9. Recommended Indexes

- all slug columns UNIQUE;
- `devices(brand_id, device_category_id)`;
- `device_problems(device_id, problem_id)` UNIQUE;
- `repair_guides(device_id, problem_id, status)`;
- `troubleshooting_questions(flow_id, order_index)`;
- `service_centers(brand_id, city, is_active)`;
- latitude/longitude indexes or spatial strategy if distance search is later optimized.

## 10. Distance Calculation

For MVP, retrieve active service centers for the selected brand and calculate distance using the Haversine formula in application code or SQL.

Later, if the dataset becomes large, use geospatial database features.
