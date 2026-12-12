document.querySelectorAll('[data-auto-dismiss]').forEach((notice) => {
    window.setTimeout(() => { notice.hidden = true; }, 3000);
});
