$(document).ready(function () {
  loadBusinesses();

  // Add Business button
  $("#addBusinessBtn").click(function () {
    $("#addForm")[0].reset();
    $("#addModal").modal("show");
  });

  // Save Add Business
  $("#saveAddBtn").click(function () {
    if (!validateForm("#addForm")) return;

    $.ajax({
      url: "ajax/add_business.php",
      method: "POST",
      data: $("#addForm").serialize(),
      dataType: "json",
      success: function (response) {
        if (response.success) {
          $("#addModal").modal("hide");
          loadBusinesses();
        } else {
          alert("Error: " + response.message);
        }
      },
      error: function () {
        alert("Server error");
      },
    });
  });

  // Edit Business - open modal and populate
  $(document).on("click", ".edit-btn", function () {
    let id = $(this).data("id");
    $.ajax({
      url: "ajax/get_business.php",
      method: "GET",
      data: { id: id },
      dataType: "json",
      success: function (data) {
        if (data) {
          $("#editId").val(data.id);
          $("#editName").val(data.name);
          $("#editAddress").val(data.address);
          $("#editPhone").val(data.phone);
          $("#editEmail").val(data.email);
          $("#editModal").modal("show");
        } else {
          alert("Business not found");
        }
      },
    });
  });

  // Save Edit Business
  $("#saveEditBtn").click(function () {
    if (!validateForm("#editForm")) return;

    $.ajax({
      url: "ajax/edit_business.php",
      method: "POST",
      data: $("#editForm").serialize(),
      dataType: "json",
      success: function (response) {
        if (response.success) {
          $("#editModal").modal("hide");
          loadBusinesses();
        } else {
          alert("Error: " + response.message);
        }
      },
    });
  });

  // Delete Business
  $(document).on("click", ".delete-btn", function () {
    let id = $(this).data("id");
    if (
      confirm(
        "Are you sure you want to delete this business? All ratings will also be deleted.",
      )
    ) {
      $.ajax({
        url: "ajax/delete_business.php",
        method: "POST",
        data: { id: id },
        dataType: "json",
        success: function (response) {
          if (response.success) {
            loadBusinesses();
          } else {
            alert("Error: " + response.message);
          }
        },
      });
    }
  });

  // Open Rating Modal when clicking on stars
  $(document).on("click", ".rating-clickable", function () {
    let businessId = $(this).data("id");
    $("#ratingBusinessId").val(businessId);
    $("#ratingForm")[0].reset();

    let $ratingStars = $("#ratingStars");
    if ($ratingStars.data("raty")) {
      $ratingStars.raty("destroy");
    }

    $ratingStars.raty({
      half: true,
      halfShow: true,
      score: 0,
      path: "images",
      click: function (score) {
        $("#ratingValue").val(score);
      },
    });

    $("#ratingModal").modal("show");
  });

  // Submit Rating
  $("#submitRatingBtn").click(function () {
    if (!validateForm("#ratingForm")) return;
    if (!$("#ratingValue").val()) {
      alert("Please select a rating");
      return;
    }

    $.ajax({
      url: "ajax/submit_rating.php",
      method: "POST",
      data: $("#ratingForm").serialize(),
      dataType: "json",
      success: function (response) {
        if (response.success) {
          $("#ratingModal").modal("hide");
          loadBusinesses();
        } else {
          alert("Error: " + response.message);
        }
      },
    });
  });

  // Helper: validate form using HTML5 validation
  function validateForm(formId) {
    let form = $(formId)[0];
    if (!form.checkValidity()) {
      form.reportValidity();
      return false;
    }
    return true;
  }

  // Load businesses and render table
  function loadBusinesses() {
    $.ajax({
      url: "ajax/get_businesses.php",
      method: "GET",
      dataType: "json",
      success: function (data) {
        let tbody = $("#tableBody");
        tbody.empty();
        $.each(data, function (index, business) {
          let avg = business.avg_rating
            ? parseFloat(business.avg_rating).toFixed(1)
            : 0;
          let serialNo = index + 1;
          let row = `<tr>
                        <td>${serialNo}</td>
                        <td>${escapeHtml(business.name)}</td>
                        <td>${escapeHtml(business.address)}</td>
                        <td>${escapeHtml(business.phone)}</td>
                        <td>${escapeHtml(business.email)}</td>
                        <td>
                            <button class="btn btn-sm btn-warning edit-btn" data-id="${business.id}">Edit</button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="${business.id}">Delete</button>
                        </td>
                        <td>
                            <div class="rating-clickable" data-id="${business.id}">
                                <div class="rating-stars" data-rating="${avg}" data-id="${business.id}"></div>
                                <small class="text-muted">(${business.rating_count || 0} ratings)</small>
                            </div>
                        </td>
                    </tr>`;
          tbody.append(row);
        });

        $(".rating-stars").each(function () {
          let rating = $(this).data("rating");
          $(this).raty({
            half: true,
            halfShow: true,
            readOnly: true,
            score: rating,
            hints: false,
            path: "images",
          });
        });
      },
    });
  }

  // Simple escape to prevent XSS
  function escapeHtml(text) {
    return $("<div>").text(text).html();
  }
});
