// Show / hide password toggle
document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var input = document.querySelector(btn.getAttribute('data-toggle-password'));
    if (!input) return;
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
  });
});

// Confirm before destructive actions
document.querySelectorAll('form[data-confirm]').forEach(function (f) {
  f.addEventListener('submit', function (e) {
    if (!window.confirm(f.getAttribute('data-confirm'))) e.preventDefault();
  });
});

// Auto-submit a form when a select changes (replaces inline onchange handlers)
document.querySelectorAll('select[data-autosubmit]').forEach(function (s) {
  s.addEventListener('change', function () { if (s.form) s.form.submit(); });
});

// Confirm before buttons that delete things (replaces inline onclick handlers)
document.querySelectorAll('[data-confirm-click]').forEach(function (b) {
  b.addEventListener('click', function (e) {
    if (!window.confirm(b.getAttribute('data-confirm-click'))) e.preventDefault();
  });
});

// Live image preview on file inputs
document.querySelectorAll('input[type=file][data-preview]').forEach(function (inp) {
  inp.addEventListener('change', function () {
    var img = document.querySelector(inp.getAttribute('data-preview'));
    if (img && inp.files[0]) img.src = URL.createObjectURL(inp.files[0]);
  });
});
