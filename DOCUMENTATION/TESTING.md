# Fixlo — Testing Plan

## 1. Authentication

### Register
- valid registration succeeds;
- duplicate email rejected;
- invalid email rejected;
- weak/invalid input handled.

### Login
- valid credentials succeed;
- invalid credentials rejected;
- logout works.

## 2. Device

- category list loads;
- brand filter works;
- device search works;
- device detail contains related problems/guides.

## 3. Troubleshooting

Test cases:
1. User completes all questions.
2. User goes back and changes an answer.
3. User restarts.
4. User skips invalidly — should be blocked/validated.
5. Result contains expected causes.
6. No-result flow displays a useful fallback.
7. Published/unpublished records are respected.

## 4. Repair Guide

- guide opens;
- steps order correctly;
- images load;
- tools are correct;
- parts are correct;
- warnings show;
- missing relationships do not cause errors;
- save guide works for authenticated user.

## 5. Service Center

- brand filter works;
- manual location works;
- browser location allowed path works;
- browser location denied path works;
- nearest-first ordering works;
- map marker data matches list;
- details page works;
- directions link is valid;
- no-result state works;
- unverified/inactive records are not presented as verified active centers.

## 6. Admin

CRUD tests for:
- categories;
- brands;
- devices;
- problems;
- troubleshooting flows/questions/options/results;
- guides/steps;
- tools/parts;
- service centers;
- repairability.

Authorization:
- non-admin cannot access admin pages;
- non-admin cannot submit admin write operations;
- admin can create/update/delete according to permissions.

## 7. Responsive Testing

At minimum:
- 360–430px mobile;
- tablet;
- 1366px+ desktop.

Check:
- navbar;
- troubleshooting options;
- guide steps;
- tables in admin;
- map/list section;
- forms.

## 8. Acceptance Test — End-to-End

```text
User opens Fixlo
→ finds device
→ chooses symptom
→ completes troubleshooting
→ sees likely causes
→ opens repair guide
→ sees tools + parts
→ scrolls to service center section
→ selects location
→ sees map + list
→ opens directions
```

The full path must work without requiring the user to understand technical database terminology.
