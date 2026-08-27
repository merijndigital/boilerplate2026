# Accessibility requirements

Aim for WCAG 2.2 AA for new and changed interfaces.

- Use semantic elements before adding ARIA.
- Keep heading levels logical in the page context; do not choose heading tags for appearance.
- Give interactive controls accessible names and use real `<button>` and `<a>` elements appropriately.
- Ensure every interaction works with a keyboard and has a visible focus state.
- For tabs and accordions, keep state attributes such as `aria-expanded`, `aria-selected`, `aria-controls`, and hidden state synchronized with the visual state where applicable.
- Support Escape for dismissible overlays and return focus sensibly.
- Use empty alt text for decorative images. For informative images, use meaningful editor-provided or attachment alt text rather than filenames or titles by default.
- Do not place text in images when HTML text can represent it.
- Maintain sufficient text, control, and focus-indicator contrast.
- Respect `prefers-reduced-motion`; essential content must remain available without GSAP or animated transitions.
- Do not rely on hover, color, or animation alone to communicate state.
- Test layouts with longer CMS content, zoom, and narrow viewports.
