// Preview the chosen photo and check type and size before submitting (PHP checks again)
(function () {
  var input = document.getElementById('photo');
  if (!input) return;
  var preview = document.getElementById('photo-preview');
  var name = document.getElementById('photo-name');
  var error = document.getElementById('photo-error');
  var oldSrc = preview.getAttribute('src');
  var problem = '';

  function showPreview(src) {
    if (src) { preview.src = src; preview.hidden = false; }
    else { preview.removeAttribute('src'); preview.hidden = true; }
  }

  input.addEventListener('change', function () {
    var file = input.files[0];
    problem = '';
    if (file && !/\.(jpe?g|png)$/i.test(file.name)) problem = 'Only JPG and PNG photos are allowed.';
    else if (file && file.size >= 2 * 1024 * 1024) problem = 'Photo must be under 2 MB.';
    error.textContent = problem;
    name.textContent = file ? file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)' : 'No photo chosen';
    showPreview(file && !problem ? URL.createObjectURL(file) : oldSrc);
  });

  input.form.addEventListener('submit', function (event) {
    if (problem) {
      event.preventDefault();
      error.scrollIntoView({ block: 'center' });
    }
  });
})();
