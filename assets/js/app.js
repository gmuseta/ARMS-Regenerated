
function togglePassword(fieldId, btn) {
  const input = document.getElementById(fieldId);
  if (!input) return;
  if (input.type === 'password') {
    input.type = 'text';
    if (btn) btn.textContent = 'Hide';
  } else {
    input.type = 'password';
    if (btn) btn.textContent = 'Show';
  }
}
function bindCapsLock(fieldId, warningId) {
  const input = document.getElementById(fieldId);
  const warn = document.getElementById(warningId);
  if (!input || !warn) return;
  function handle(event) {
    warn.style.display = (event.getModifierState && event.getModifierState('CapsLock')) ? 'block' : 'none';
  }
  input.addEventListener('keyup', handle);
  input.addEventListener('keydown', handle);
}
