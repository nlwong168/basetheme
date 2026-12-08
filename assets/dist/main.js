/**
 * Theme JS. Bootstrap's JS is already loaded (window.bootstrap).
 * Example: enable all tooltips on the page.
 */
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
  new bootstrap.Tooltip(el);
});
