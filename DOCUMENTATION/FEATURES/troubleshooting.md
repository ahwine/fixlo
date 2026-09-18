# Feature Specification — Smart Troubleshooting

## Objective

Help a user move from an uncertain symptom to a set of likely causes through a short, understandable, rule-based question flow.

## User flow

```text
Select device
→ Select problem
→ Answer questions
→ Receive diagnosis summary
```

## Input

- device/category;
- problem/symptom;
- answers.

## Question design

Questions should be:
- easy to understand;
- observable by a normal user;
- relevant to the selected problem;
- short;
- ordered from high-information questions to lower-information questions.

Avoid jargon such as “VRM failure” unless explained.

## Question types

MVP:
- Yes/No;
- single choice.

Future:
- multiple choice;
- numeric measurements.

## Result calculation

Each answer contributes to configured cause weights.

Example:

```text
Problem: Laptop overheating

Q1: Does the laptop become very hot?
Yes → overheating +3

Q2: Is the fan loud?
Yes → fan_issue +2

Q3: Does it happen during heavy use?
Yes → cooling_system +2
```

The result should be phrased as:

> “Based on your answers, these are the most likely causes.”

Never present the result as a guaranteed diagnosis.

## Result content

- likely cause;
- why it may match the answers;
- affected component;
- severity/risk;
- estimated time/cost if configured;
- connected guides.

## No-result state

Example:

> “Fixlo could not narrow this problem to a single cause from the available questions.”

Then provide:
- retry troubleshooting;
- browse device guides;
- service-center locator for the brand.

## Acceptance Criteria

- [ ] User can select a device.
- [ ] User can select a problem.
- [ ] Questions load in configured order.
- [ ] Answer selection is required before continue.
- [ ] Back navigation works.
- [ ] Answer logic affects result.
- [ ] Result shows likely causes.
- [ ] Result links to at least one relevant solution when available.
- [ ] User can restart.
- [ ] No-result state is handled.
- [ ] Flow cannot be manipulated to access unpublished admin content.
