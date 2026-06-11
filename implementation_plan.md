# Emergency Management UI Theme Overhaul

## Goal Description

Apply a unified, premium "Cyber‑Neon" dark theme (glass‑morphism, neon accents) to the entire HMS application, and set a high‑resolution background image for the home page (`welcome.blade.php`). This includes:
- Centralising Tailwind configuration.
- Updating the main layout (`layouts/admin.blade.php` and `layouts/app.blade.php` if existent) with the theme colors, glass panel classes, and background gradient.
- Adding a reusable CSS snippet for the background image and ensuring it works on both light/dark modes.
- Refactoring all public‑facing Blade views (`welcome`, `services`, `metrics`, `contact`, etc.) to use the new component‑based footer and header.
- Adding the background image asset to `public/images/home_bg.jpg` (or a placeholder) and referencing it via CSS.
- Verifying that the UI appears correctly on desktop and mobile.

## User Review Required

[!IMPORTANT] Review the proposed file changes and confirm the background image you want to use (provide a URL or upload the image). If you have a preferred colour palette tweaks, let me know.

## Open Questions

- What is the exact background image file (name & path) you want for the home page? If you have a URL, I can download it; otherwise I will add a placeholder `home_bg.jpg`.
- Should the theme be applied to the admin dashboard as well, or only the public pages?
- Do you want any additional components (e.g., a hero section) added to the home page?

## Proposed Changes

---
### Tailwind Config & Global Styles
- Update `resources/css/app.css` (or create if missing) with the Cyber‑Neon colour palette and glass‑morphism utilities.
- Ensure `tailwind.config.js` includes `darkMode: 'class'` and extends `colors.cyber` as defined earlier.
- Add a global `.home-bg` class that sets `background-image: url('/images/home_bg.jpg')` with `background-size: cover` and overlay gradient.

---
### Layout Files
- **[MODIFY]** `resources/views/layouts/admin.blade.php` – inject the new `<style>` block for `.home-bg` and apply the `home-bg` class to the `<body>` when on the welcome route.
- **[MODIFY]** `resources/views/layouts/app.blade.php` (if exists) – same changes for public layout.

---
### Home Page (`welcome.blade.php`)
- Add `class="home-bg"` to the main container.
- Optionally insert a centered hero headline with neon text.

---
### Other Public Pages
- Update `services.blade.php`, `metrics.blade.php`, `contact.blade.php` to use the shared header/footer includes and apply the glass‑panel classes.

---
### Asset
- **[NEW]** `public/images/home_bg.jpg` – placeholder image (will be replaced by user‑provided file).

---
### Footer Component
- Already created; ensure all pages `@include('components.footer')`.

---
### Verification Plan

### Automated Tests
- Run `php artisan serve` and browse `/`, `/services`, `/metrics`, `/contact` to verify the background image loads and the theme colours are consistent.
- Use `php artisan view:clear` to ensure compiled views update.

### Manual Verification
- Check responsive layout on mobile widths.
- Confirm dark mode toggles (if any) preserve the theme.
- Verify the background image does not obscure text (use a dark overlay).

If you approve this plan, I will proceed with the file modifications and asset addition.
