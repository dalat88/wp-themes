// Keep secondary thumbnails off the network while the main image loads.
(() => {
  const primary = document.querySelector('.ckvd-film .ckvd-vcard:first-child img');
  const reveal = () => {
    document.querySelectorAll('template[data-after-cover]').forEach(slot => {
      slot.replaceWith(slot.content.cloneNode(true));
    });
  };
  if (!primary || primary.complete) {
    reveal();
    return;
  }
  const timer = setTimeout(reveal, 1500);
  const finish = () => {
    clearTimeout(timer);
    reveal();
  };
  primary.addEventListener('load', finish, { once: true });
  primary.addEventListener('error', finish, { once: true });
})();
