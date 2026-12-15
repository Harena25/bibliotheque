// Ouverture / fermeture des modales : <button data-modal-open="id" data-modal-name="…">
document.addEventListener('click', function (e) {
  var opener = e.target.closest('[data-modal-open]');
  if (opener) {
    var modal = document.getElementById(opener.getAttribute('data-modal-open'));
    if (!modal) return;
    var name = modal.querySelector('[data-modal-target]');
    if (name && opener.dataset.modalName) name.textContent = opener.dataset.modalName;
    var form = modal.querySelector('form');
    if (form && opener.dataset.modalAction) form.setAttribute('action', opener.dataset.modalAction);
    modal.hidden = false;
    return;
  }
  var closer = e.target.closest('[data-modal-close]');
  if (closer || e.target.classList.contains('backdrop')) {
    var m = e.target.closest('.backdrop');
    if (m) m.hidden = true;
  }
});
document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') document.querySelectorAll('.backdrop').forEach(function (m) { m.hidden = true; });
});
// Désactive le bouton d'envoi pendant la soumission
document.addEventListener('submit', function (e) {
  var confirmation = e.target.getAttribute('data-confirm');
  if (confirmation && !window.confirm(confirmation)) {
    e.preventDefault();
    return;
  }
  var btn = e.target.querySelector('[data-submit]');
  if (btn) { btn.disabled = true; }
});
