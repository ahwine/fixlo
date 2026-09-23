# Fixlo — User Flows

## 1. Main Flow

```text
HOME
  ↓
DEVICE SELECTION
  ↓
PROBLEM / SYMPTOM
  ↓
TROUBLESHOOTING QUESTIONS
  ↓
DIAGNOSIS RESULT
  ↓
REPAIR GUIDE & SOLUTIONS
  ├── Guide overview
  ├── Steps
  ├── Tools
  ├── Parts
  └── Service Center Locator
          ├── Map
          └── Service center list
```

## 2. Scenario — User Only Knows the Symptom

Example: “Laptop turns off while gaming.”

```text
Home
→ Troubleshoot
→ Select Laptop
→ Select "Shuts down unexpectedly"
→ Question: Does it get very hot?
→ Yes
→ Question: Does the fan run loudly?
→ Yes
→ Question: Does the issue happen under heavy load?
→ Yes
→ Diagnosis
→ Possible causes: overheating/cooling system issue
→ Repair Guide & Solutions
→ Tools + Parts
→ Service Center Map at bottom
```

## 3. Troubleshooting State Model

Recommended state:

```text
START
  ↓
DEVICE_SELECTED
  ↓
PROBLEM_SELECTED
  ↓
QUESTIONING
  ↓
RESULT
  ↓
SOLUTION_PAGE
```

Possible recovery states:
- back to previous question;
- restart;
- invalid/unfinished flow;
- no matching result;
- result exists but no guide is linked.

## 4. Decision-free design

Fixlo does not show a “DIY vs Service Center” decision card.

Instead, the diagnosis page provides several relevant next resources. The user chooses what to do.

Example:

```text
Diagnosis
↓
Possible causes
↓
Repair Guide & Solutions
  ├─ Clean cooling system
  ├─ Replace thermal paste
  ├─ Required tools
  ├─ Potential parts
  └─ Official service centers
```

## 5. Service Center Discovery Flow

### From a repair solution

```text
Repair Guide & Solutions
        ↓
Need Professional Help? (informational section)
        ↓
Service Center Map
        ↓
Select marker
        ↓
Service Center Detail
        ↓
Directions
```

### Directly from navigation

```text
Service Centers
  ↓
Select Brand / Search Location
  ↓
Map + List
  ↓
Service Center Detail
```

## 6. Saved Guide Flow

```text
Guide page
→ Save Guide
→ Login required if guest
→ Saved successfully
→ Account / Saved Guides
```

## 7. Repair History Flow

For MVP, a repair-history item can be created after completing a troubleshooting session or from a guide page.

```text
Troubleshooting / Guide
→ Save to Repair History
→ User account
→ Repair History
→ Open history detail
```
