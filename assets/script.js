$(function () {
  $("#year").text(new Date().getFullYear());

  $("#registrationForm").on("submit", function (event) {
    let valid = true;
    let firstInvalid = null;

    $(this).find("[required]").each(function () {
      const value = $(this).val().trim();
      if (!value) {
        valid = false;
        $(this).css("border-color", "#e05265");
        if (!firstInvalid) firstInvalid = this;
      } else {
        $(this).css("border-color", "#dce3ef");
      }
    });

    const email = $("#email").val().trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email && !emailPattern.test(email)) {
      valid = false;
      $("#email").css("border-color", "#e05265");
      firstInvalid = firstInvalid || $("#email")[0];
    }

    if (!valid) {
      event.preventDefault();
      alert("Please complete all required fields and enter a valid email address.");
      if (firstInvalid) firstInvalid.focus();
    }
  });

  $("input, select, textarea").on("input change", function () {
    $(this).css("border-color", "#dce3ef");
  });
});
