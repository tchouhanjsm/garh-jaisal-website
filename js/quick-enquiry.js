(() => {
  const dialog = document.getElementById('quick-enquiry-dialog');
  if (!dialog) {
    if (window.parent !== window && document.body.classList.contains('quick-enquiry-frame')) {
      document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !event.defaultPrevented) {
          window.parent.postMessage('gj:close-quick-enquiry', window.location.origin);
        }
      });
    }
    return;
  }
  if (typeof dialog.showModal !== 'function') return;

  const frame = dialog.querySelector('iframe');
  let opener;
  for (const trigger of document.querySelectorAll('[data-quick-enquiry-trigger]')) {
    trigger.setAttribute('aria-haspopup', 'dialog');
    trigger.setAttribute('aria-controls', dialog.id);
    trigger.addEventListener('click', event => {
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      opener = trigger;
      if (!frame.hasAttribute('src')) frame.src = frame.dataset.src;
      dialog.showModal();
    });
  }
  dialog.addEventListener('close', () => opener?.focus());
  window.addEventListener('message', event => {
    if (dialog.open && event.source === frame.contentWindow && event.origin === window.location.origin
        && event.data === 'gj:close-quick-enquiry') dialog.close();
  });
})();
