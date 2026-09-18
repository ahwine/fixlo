# Feature Specification — Repair Guide & Solutions

## Objective

Provide one coherent page where the user can understand the problem, follow a repair guide, see the tools/parts required, and find an official/authorized service center near the bottom of the page.

## Page hierarchy

```text
1. Breadcrumb
2. Problem/Diagnosis context
3. Guide title
4. Metadata
5. Intro/Summary
6. Warnings + prerequisites
7. Tools
8. Parts
9. Step-by-step guide
10. Related guides
11. Need Professional Help?
12. Service Center Map + List
```

## Header

Display:
- device name;
- problem title;
- guide title;
- difficulty;
- estimated time;
- risk.

## Tools

Separate:
- required tools;
- optional tools.

Each tool can link to its tool detail page.

## Parts

Separate:
- required parts;
- optional parts.

Each part can link to its detail page.

## Guide steps

Each step contains:
- step number;
- title;
- instructions;
- optional image;
- optional warning.

## Progress

MVP options:
- visual progress while scrolling;
- optional “Mark step complete”.

Avoid a complicated real-time repair workflow in the first implementation.

## Service center section

Located at the bottom after the guide and related resources.

Heading example:

**Need Professional Help?**

Supporting text:

> “Find an official or authorized service center for this brand near your location.”

This is informational and does not replace the user's own decision.

## Acceptance Criteria

- [ ] Guide page is reachable from diagnosis.
- [ ] Guide metadata is shown.
- [ ] Warnings/prerequisites appear before relevant repair steps.
- [ ] Tools and parts appear on the same page.
- [ ] Steps are ordered correctly.
- [ ] Related service centers use the relevant brand.
- [ ] Service center locator is placed in the lower section.
- [ ] Map has an accessible text list equivalent.
- [ ] Missing tools/parts do not break the page.
- [ ] Missing service centers do not break the page.
