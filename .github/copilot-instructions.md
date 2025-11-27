# COPILOT_RULES.md

## GitHub Copilot – Project Rules

These rules define how GitHub Copilot should generate and modify code within this project. Copilot must always follow these instructions unless explicitly told otherwise.

---

## 1. Layout Styles

The project contains two layout styles:

* **Horizontal Layout**
* **Vertical Layout**

### Rules

* When an edit request targets one specific layout, modify **only that layout**.
* Do **not** modify the other layout.
* The non-targeted layout must remain unchanged.

---

## 2. Footer Styles

The project contains two footer styles:

* **Small Footer**
* **Large Footer**

### Rules

* When a request targets a specific footer style, modify **only that footer style**.
* Do **not** apply changes to the other footer.
* Keep the non-targeted footer exactly as it is.

---

## 3. Responsive Design Rules

When implementing or editing responsive design:

* Apply responsive changes **only to small devices** (mobile and tablet) when specified.
* Do **not** apply these changes to large screens (laptops or desktops).
* Large-screen styles must remain unchanged unless explicitly instructed.

---

## 4. Targeted Device Styling Rules

When applying new styling edits:

* Apply the changes **only** to the device size you specify (small devices or large devices).
* If you target **small devices**, do **not** modify styles for large screens.
* If you target **large screens**, do **not** modify styles for small devices.
* Only the targeted device size should receive the requested styling changes.

---

## Important Note

Copilot should always follow these rules whenever generating or modifying code related to layouts, footers, or responsive behavior.
