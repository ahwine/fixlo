# FIXLO — Product & Technical Specification

**Project:** Fixlo  
**Positioning:** Electronics troubleshooting, repair guidance, and service-center discovery platform  
**Primary flow:** Device → Problem/Symptom → Troubleshooting → Diagnosis → Repair Guide & Solutions → Service Center Locator  
**Audience:** General public, students, device owners, beginner DIY repairers  
**Project type:** Web application / SMK RPL UKK  

## Core principle

Fixlo does not make the repair decision for the user. It provides structured information so the user can decide what to do next.

## Scope summary

Fixlo helps users:
- identify a device problem through guided troubleshooting;
- understand likely causes and affected components;
- read step-by-step repair guides;
- see required tools and parts in the same solution page;
- find nearby official/authorized brand service centers on a map when professional help is needed;
- save guides and view repair history;
- search and browse devices, problems, guides, tools, parts, and service centers.

Admin manages all content, troubleshooting flows, devices, guides, tools, parts, repairability data, and service-center records.

## Documentation index

1. `PRD.md` — product requirements
2. `PERSONAS-USER-STORIES.md` — personas and user stories
3. `USER-FLOWS.md` — detailed user journeys and flow diagrams
4. `SITEMAP.md` — sitemap and page hierarchy
5. `DATABASE.md` — database design and ERD
6. `DESIGN-SYSTEM.md` — visual and UX rules
7. `COMPONENTS.md` — reusable UI component specification
8. `TECHNICAL-SPEC.md` — Laravel architecture and implementation rules
9. `FEATURES/troubleshooting.md` — troubleshooting feature specification
10. `FEATURES/repair-guide-solutions.md` — combined repair guide, tools, parts, service-center page
11. `FEATURES/service-center-locator.md` — map/service-center specification
12. `TESTING.md` — testing and acceptance strategy
13. `SEED-DATA.md` — initial seed-data plan
14. `IMPLEMENTATION-TASKS.md` — implementation roadmap
15. `AGENTS.md` — AI/vibe-coding rules

## Out of scope

- technician marketplace
- technician dispatch/booking
- online payment
- ecommerce checkout
- live technician chat
- GPS tracking of technicians
- technician ratings/ranking
- real AI diagnosis
- mobile application

## Working rule

Build the smallest complete version first. Content is database-driven; do not hardcode device, guide, troubleshooting, tool, part, or service-center records inside Blade templates.
