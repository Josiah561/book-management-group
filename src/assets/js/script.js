// Ask before submitting any form that has data-confirm="..."
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll("form[data-confirm]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      if (!window.confirm(form.dataset.confirm)) {
        event.preventDefault();
      }
    });
  });
});
document.addEventListener("DOMContentLoaded", function () {
  // Stop the submit if a required field is empty or only spaces
  document.querySelectorAll("form").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      let firstInvalid = null;

      form.querySelectorAll("[required]").forEach(function (field) {
        const empty = field.value.trim() === "";
        field.classList.toggle("input-error", empty);
        if (empty && !firstInvalid) {
          firstInvalid = field;
        }
      });

      if (firstInvalid) {
        event.preventDefault();
        firstInvalid.focus();
      }
    });
  });

  // Remove success messages after 4 seconds
  document.querySelectorAll(".alert-success").forEach(function (alert) {
    setTimeout(function () {
      alert.remove();
    }, 4000);
  });
});
