// script.js
$(document).ready(function() {

  // ✅ Validation for Full Name (only letters allowed)
  $("input[name='full_name']").on("input", function() {
    // Remove digits and special characters
    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
  });

  // ✅ Validation for Phone Number (only digits, max 10)
  $("input[name='phone']").on("input", function() {
    // Allow only digits
    this.value = this.value.replace(/[^0-9]/g, '');

    // Limit to 10 digits
    if (this.value.length > 10) {
      alert("Phone number cannot be more than 10 digits!");
      this.value = this.value.slice(0, 10);
    }
  });

  // ✅ Image Preview before upload
  $("input[name='profile_image']").on("change", function(event) {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        let imgPreview = $("#imgPreview");
        if (imgPreview.length === 0) {
          imgPreview = $("<img id='imgPreview' style='max-width:100px;margin-top:8px;border-radius:6px;'>");
          $("input[name='profile_image']").after(imgPreview);
        }
        imgPreview.attr("src", e.target.result);
      };
      reader.readAsDataURL(file);
    }
  });

  // ✅ Confirm Reset
  $("input[type='reset']").on("click", function(e) {
    if (!confirm("Are you sure you want to clear the form?")) {
      e.preventDefault();
    }
  });

  // ✅ Confirm Delete (optional for display.php delete buttons)
  $(".deleteBtn").on("click", function(e) {
    if (!confirm("Do you really want to delete this record?")) {
      e.preventDefault();
    }
  });

});
