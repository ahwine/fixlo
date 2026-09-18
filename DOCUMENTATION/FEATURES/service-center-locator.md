# Feature Specification — Service Center Locator

## Objective

Help a user locate official or authorized brand service centers near a chosen location, especially from the bottom section of a Repair Guide & Solutions page.

## Entry points

1. From a repair guide/solution page.
2. From the main Service Centers navigation.
3. From a troubleshooting result when relevant.

## Context-aware behavior

When entered from a guide for a known brand:
- preselect the brand;
- show only matching verified records by default;
- optionally allow the user to change the brand.

Example:

```text
ASUS TUF Gaming F15
↓
Service Center Locator
↓
ASUS selected
```

## Location modes

### Mode A — Browser location
User explicitly chooses “Use My Location”.

The browser requests permission. If denied, show the manual search option.

### Mode B — Manual location
User enters a city, district, or place name, or chooses a predefined location.

### Mode C — No location
Show service-center list by brand/city without distance sorting.

## Map + list

The map and list represent the same data.

### Map marker
Clicking a marker opens:
- name;
- type;
- distance;
- address;
- details action.

### List card
Shows:
- name;
- Official/Authorized badge;
- distance;
- city;
- address;
- phone;
- opening hours;
- service support;
- View Details;
- Directions.

## Verification

Every service-center record should store:
- verification source;
- verification date;
- type (official/authorized);
- active status.

Admin must be able to update verification metadata.

Never label a center “Official” solely because a user submitted it.

## Empty states

### No service centers nearby
> “No verified service centers were found within the selected radius.”

Actions:
- expand radius;
- change location;
- open all service centers for the brand.

### No verified service centers for brand
> “Fixlo does not currently have a verified service-center record for this brand in this area.”

## Directions

Generate a navigation link from the service center coordinates/address. The exact external navigation provider can be changed later.

## Acceptance Criteria

- [ ] User can filter by brand.
- [ ] User can provide/choose a location.
- [ ] Active verified service centers load.
- [ ] Map markers match list records.
- [ ] Distance can be shown when a reference location is available.
- [ ] User can view detail.
- [ ] User can open directions.
- [ ] Denied location permission is handled.
- [ ] Empty state is handled.
- [ ] Verification metadata is stored.
- [ ] Map is not the only way to access service-center information.
