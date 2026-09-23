# Fixlo — Personas & User Stories

## 1. Persona A — Device Owner

**Goal:** Understand why a device has a problem before deciding what to do.

**Pain points:**
- Does not know technical terminology.
- Finds random tutorials with different instructions.
- Is unsure which repair guide applies to the exact device.

## 2. Persona B — Beginner DIY Repairer

**Goal:** Follow a safe, structured repair guide.

**Pain points:**
- Does not know which screwdriver/tool is required.
- Needs step-by-step images.
- Wants to understand difficulty and risk before opening the device.

## 3. Persona C — User Seeking Professional Help

**Goal:** Find the nearest official/authorized service center.

**Pain points:**
- Search results can mix official centers with ordinary repair shops.
- Wants address, hours, phone, and directions in one place.

## 4. Persona D — Admin/Content Manager

**Goal:** Maintain trustworthy repair content and service-center records.

**Pain points:**
- Troubleshooting logic becomes difficult to maintain if hardcoded.
- Guides need relationships with devices, tools, parts, and problems.

## 5. User Stories

### Device discovery
- As a user, I want to search my device so I can find relevant information.
- As a user, I want to browse devices by category so I can find my model when I do not know the exact name.

### Troubleshooting
- As a user, I want to select a symptom so I do not need to know the technical cause beforehand.
- As a user, I want to answer simple questions so Fixlo can narrow down likely causes.
- As a user, I want to go back to a previous troubleshooting question so I can correct an answer.
- As a user, I want to restart the troubleshooting flow so I can try again.

### Diagnosis
- As a user, I want to see possible causes so I understand what may be wrong.
- As a user, I want to see affected components so I can understand what the repair involves.
- As a user, I want time/cost/risk information so I can prepare before repairing.

### Repair solution
- As a user, I want the guide, tools, and parts on one page so I do not have to jump between pages.
- As a user, I want warnings before risky steps so I can avoid common mistakes.
- As a user, I want a step-by-step guide with images so I can follow it.

### Service center
- As a user, I want to see nearby official/authorized service centers so I can seek professional help.
- As a user, I want both a map and a list so I can compare locations.
- As a user, I want directions so I can navigate to the selected center.
- As a user, I want the center's verification/source date so I can understand how current the information is.

### Account
- As a user, I want to save guides for later.
- As a user, I want to see my repair history.

### Admin
- As an admin, I want to create troubleshooting flows without changing source code.
- As an admin, I want to connect guides to tools and parts.
- As an admin, I want to manage service-center verification information.
