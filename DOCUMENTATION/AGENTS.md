# Fixlo — AI/Vibe Coding Rules

You are working on Fixlo, a Laravel-based electronics troubleshooting and repair-guidance web application.

## Product rules

1. Fixlo is not a technician marketplace.
2. Fixlo is not a booking system.
3. Fixlo is not an online store.
4. Fixlo does not perform real AI diagnosis in MVP.
5. Fixlo does not make a “DIY vs service center” decision for the user.
6. The user is given information and connected resources so they can decide what to do.
7. Repair Guide, Tools, Parts, and Service Center Locator belong to one connected solution experience.
8. The service-center map/list is positioned near the bottom of the Repair Guide & Solutions page.
9. Official/authorized claims require stored verification metadata.

## Technical rules

1. Use Laravel conventions.
2. Use Blade for frontend rendering.
3. Use Tailwind CSS.
4. Use MySQL.
5. Use Vite.
6. Keep business logic out of Blade.
7. Use services for non-trivial business logic.
8. Use Form Requests for complex validation.
9. Use policies/middleware for authorization.
10. Use Eloquent relationships instead of repeated raw queries when appropriate.
11. Do not hardcode database content in Blade.
12. Use reusable Blade components.
13. Do not introduce unnecessary dependencies.
14. Do not modify unrelated files.
15. Keep controllers thin.
16. Write tests for important logic.

## Design rules

1. No gradients.
2. No emoji.
3. SVG icons only.
4. Use solid colors.
5. Keep the interface modern, clean, and professional.
6. Avoid generic “AI slop” visual patterns.
7. Do not overuse cards.
8. Maintain consistent spacing and typography.
9. Keep public UI simple and informative.
10. Provide accessible text alternatives for map content.

## Data rules

1. Devices, guides, tools, parts, troubleshooting flows, and service centers must come from the database.
2. Use verified service-center metadata.
3. Never fabricate official status in production content.
4. Demo/seed content must be identifiable as demo content until verified.
5. User location should not be stored by default.

## Coding behavior

Before changing architecture:
- inspect current code;
- understand existing conventions;
- make the smallest change that solves the task;
- preserve unrelated behavior.

Before adding a new package, ask whether Laravel/Tailwind/vanilla JS already solves the requirement.

When generating code:
- provide complete files when requested;
- avoid pseudo-code in production files;
- include validation and error handling;
- do not leave dead code.

## Definition of done

A feature is not done until:
- UI works on mobile and desktop;
- validation exists;
- authorization exists where needed;
- empty/error states are handled;
- relevant relationships are correct;
- test cases are covered for important logic.
