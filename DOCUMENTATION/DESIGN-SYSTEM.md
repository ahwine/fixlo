# Fixlo — Design System

## 1. Visual Direction

**Keywords:** professional, modern, clean, technical, trustworthy, structured, approachable.

Avoid:
- excessive decoration;
- generic dashboard aesthetics;
- gradients;
- emoji;
- oversized glassmorphism;
- random illustrations unrelated to the product;
- excessive cards everywhere.

Use:
- solid colors;
- clear hierarchy;
- generous whitespace;
- strong typography;
- subtle borders;
- restrained shadows;
- SVG icons only.

## 2. Color Tokens

```text
Primary       #0F172A
Secondary     #1E293B
Accent Blue   #2563EB
Success       #16A34A
Warning       #F59E0B
Danger        #DC2626
Background    #F8FAFC
Surface       #FFFFFF
Border        #E2E8F0
Text Primary  #0F172A
Text Secondary#64748B
Text Muted    #94A3B8
```

## 3. Typography

Use one clean UI font consistently across the application. Define the font stack in Tailwind/config rather than setting fonts ad hoc in individual Blade files.

Suggested hierarchy:
- H1: 36–48px desktop;
- H2: 28–36px;
- H3: 20–24px;
- body: 15–17px;
- metadata: 13–14px.

## 4. Layout

Max content width: approximately 1200–1280px.

Desktop:
- two-column layouts only where they improve information density;
- map/list can use a 60/40 or 55/45 split.

Mobile:
- stack columns;
- keep map and list accessible;
- sticky controls only when useful.

## 5. Buttons

Primary:
- solid accent blue;
- white text;
- medium radius;
- clear hover/focus state.

Secondary:
- white/surface;
- border;
- dark text.

Danger:
- reserved for destructive admin actions.

Never use gradient buttons.

## 6. Status Badges

Use badges sparingly for:
- difficulty;
- risk;
- published/draft;
- official/authorized;
- open/closed.

## 7. Icons

Use Lucide or Heroicons as inline SVG components.

Never use emoji as UI icons.

## 8. Troubleshooting UI

The question screen should emphasize one question at a time.

Recommended structure:

```text
Breadcrumb
Progress: Question 3 of 6

Question title
Short helper text

[ Answer A ]
[ Answer B ]
[ Answer C ]

Back                Continue
```

Avoid a long survey-like form.

## 9. Diagnosis UI

Use a strong result header followed by structured sections:

```text
Diagnosis
Problem summary
Possible causes
Affected components
Severity / time / cost
Related solutions
```

Do not label the UI as a final absolute diagnosis. Use wording such as “Possible causes” or “Likely causes based on your answers.”

## 10. Repair Guide & Solutions UI

Recommended order:
1. problem/diagnosis context;
2. guide title + metadata;
3. warnings/prerequisites;
4. tools;
5. parts;
6. steps;
7. related guides;
8. service-center section at bottom.

## 11. Service Center Map UI

The map must always have a text list counterpart.

Desktop:
- map left;
- list right.

Mobile:
- map first;
- list below, or switchable map/list tabs.

Each marker opens a compact preview with:
- name;
- distance;
- official/authorized status;
- address;
- details action.

## 12. Images

Use real device/repair images when available. Optimize image size and use consistent aspect ratios for cards.

Do not rely on huge hero imagery if it harms loading speed.
