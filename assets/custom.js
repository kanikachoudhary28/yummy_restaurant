$(document).ready(function () {
  // Register Form
  $("#registerForm").on("submit", function (e) {
    e.preventDefault();
    $("#registerError").addClass("d-none").text("");
    $("#registerSuccess").addClass("d-none").text("");
    var formData = $(this).serialize();
    $.ajax({
      url: "register.php",
      type: "POST",
      data: formData,
      success: function (response) {
        if (response === "success") {
          $("#registerSuccess")
            .removeClass("d-none")
            .text("Registration completed!");
        } else {
          $("#registerError").removeClass("d-none").text(response);
        }
      },
      error: function () {
        $("#registerError")
          .removeClass("d-none")
          .text("Something wrong, Try again");
      },
    });
  });

  // Login Form
  $("#loginForm").on("submit", function (e) {
    e.preventDefault();
    $("#loginError").addClass("d-none").text("");
    var formData = $(this).serialize();
    $.ajax({
      url: "/php/restaurant/login.php",
      type: "POST",
      data: formData,
      success: function (response) {

        response = response.trim();

        if (response === "admin") {
          window.location.href = "/php/restaurant/admin/dashboard.php";
        } else if (response === "restaurant") {
          window.location.href = "/php/restaurant/restaurant/dashboard.php";
        } else if (response === "user") {
          window.location.href = "/php/restaurant/user/home.php";
        } else if(response==="email_error") {
          $("#loginError")
            .removeClass("d-none")
            .text("Email not found!");
        } else
          $("#loginError")
            .removeClass("d-none")
            .text("Incorrect password!");
        }
    });
  });

  // Add Restaurant Button
  $("#addRestBtn").click(function () {
    const name = $("#restName").val().trim();
    const email = $("#restEmail").val().trim();
    const password = $("#restPassword").val().trim();

    if (!name || !email || !password) {
      $("#formMsg").html(
        '<div class="alert alert-danger">Please fill all required fields</div>',
      );
      return;
    }

    $("#addRestBtn")
      .html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Adding...')
      .prop("disabled", true);

    $.ajax({
      url: "/php/restaurant/admin/add-restaurant.php",
      method: "POST",
      data: {
        name: name,
        email: email,
        password: password,
      },

      success: function (res) {
        res = res.trim();
        if (res === "success") {
          $("#formMsg").html(
            '<div class="alert alert-success">Restaurant added successfully!</div>',
          );
          $("#restName, #restEmail, #restPassword").val("");
        } else if (res === "exists") {
          $("#formMsg").html(
            '<div class="alert alert-danger">Email already registered</div>',
          );
        } else {
          $("#formMsg").html(
            '<div class="alert alert-danger">Something wrong! Try again</div>',
          );
        }
      },
      error: function () {
        $("#formMsg").html(
          '<div class="alert alert-danger">Server error! Try again</div>',
        );
      },
      complete: function () {
        $("#addRestBtn")
          .html('<i class="fa-solid fa-plus me-1"></i>Add Restaurant')
          .prop("disabled", false);
      },
    });
  });

  $("#profileForm").submit(function (e) {
    e.preventDefault();

    $.ajax({
      url: "save_profile.php",
      type: "POST",
      data: $(this).serialize(),
      success: function (response) {
        setTimeout(function () {
          window.location.href = "dashboard.php";
        }, 500);
      },
      error: function () {
        alert("Something went wrong!");
      },
    });
  });
  $("#saveFoodBtn").click(function () {
    let food_name = $("#food_name").val().trim();
    let price = $("#price").val().trim();
    let description = $("#description").val().trim();

    let images = $("#food_image")[0].files;

    if (!food_name || !price || !description || !images) {
      $("#foodMsg").html(
        '<div class="alert alert-danger">Fill all fields</div>',
      );

      return;
    }

    let formData = new FormData();

    formData.append("food_name", food_name);
    formData.append("price", price);
    formData.append("description", description);
    $.each(images, function (key, img) {
      formData.append("food_images[]", img);
    });

    $.ajax({
      url: "save_food.php",
      type: "POST",
      data: formData,

      processData: false,
      contentType: false,

      success: function (res) {
        res = res.trim();

        if (res === "success") {
          window.location.href = "dashboard.php";
        } else {
          $("#foodMsg").html(
            '<div class="alert alert-danger">Something went wrong</div>',
          );
        }
      },
    });
  });
  $(document).on("click", ".addCartBtn", function () {
    let food_id = $(this).data("id");
    $.ajax({
      url: "add-to-cart.php",
      type: "POST",
      data: {
        food_id: food_id,
      },
      success: function (res) {
        alert(res);
      },
    });
  });
  $(document).on("click", ".removeCartBtn", function () {
    let cart_id = $(this).data("id");
    $.ajax({
      url: "remove-cart.php",
      type: "POST",
      data: {
        cart_id: cart_id,
      },
      success: function (res) {
        location.reload();
      },
    });
  });
  $(document).on("click", ".increaseBtn", function () {
    let cart_id = $(this).data("id");
    $.ajax({
      url: "update-quantity.php",
      type: "POST",
      data: {
        cart_id: cart_id,
        type: "increase",
      },
      success: function (res) {
        location.reload();
      },
    });
  });
  $(document).on("click", ".decreaseBtn", function () {
    let cart_id = $(this).data("id");
    $.ajax({
      url: "update-quantity.php",
      type: "POST",
      data: {
        cart_id: cart_id,
        type: "decrease",
      },
      success: function (res) {
        location.reload();
      },
    });
  });
  $(document).on("click", ".wishlistBtn", function () {
    let button = $(this);

    let food_id = button.data("id");

    $.ajax({
      url: "add-wishlist.php",

      type: "POST",

      data: {
        food_id: food_id,
      },

      success: function (res) {
        if (res.trim() == "added") {
          button.html('<i class="bi bi-heart-fill text-danger"></i>');
        } else {
          button.html('<i class="bi bi-heart"></i>');
        }
      },
    });
  });
  $(document).on("click", ".removeWishBtn", function () {
    let button = $(this);
    let food_id = button.data("id");
    if (!confirm("Do you want to remove it from the wishlist?")) {
      return;
    }

    $.ajax({
      url: "remove_wishlist.php",
      type: "POST",
      data: { food_id: food_id },
      success: function (res) {
        if (res.trim() == "deleted") {
          button.closest(".col-md-4").remove();
        }
      },
    });
  });
  $(document).on("click", ".deleteFoodBtn", function () {
    // alert("clicked");
    let button = $(this);

    let food_id = button.data("id");

    $.ajax({
      url: "delete_food.php",

      type: "POST",

      data: {
        food_id: food_id,
      },

      success: function (res) {
        console.log(res);

        if (res.trim() == "deleted") {
          button.closest(".col-md-4").remove();
        }
      },
    });
  });
  $("#updateFoodBtn").on("click", function () {
    let food_id = $("#food_id").val();
    let food_name = $("#food_name").val().trim();
    let price = $("#price").val().trim();
    let description = $("#description").val().trim();
    let images = $("#food_image")[0].files;

    if (!food_name || !price || !description) {
      $("#msg").html('<div class="alert alert-danger">Fill all fields!</div>');
      return;
    }

    let formData = new FormData();
    formData.append("food_id", food_id);
    formData.append("food_name", food_name);
    formData.append("price", price);
    formData.append("description", description);

    $.each(images, function (key, img) {
      formData.append("food_image[]", img);
    });

    $.ajax({
      url: "update_food.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (res) {
        res = res.trim();
        if (res === "success") {
          window.location.href = "dashboard.php";
        } else {
          $("#msg").html(
            '<div class="alert alert-danger">something went wrong!</div>',
          );
        }
      },
    });
  });
  $(document).on("click", ".buyNowBtn", function () {
    const food_id = $(this).data("id");
    $.ajax({
      url: "buy_now.php",

      type: "POST",

      data: {
        food_id: food_id,
      },

      success: function (res) {
        if (res === "success") {
          window.location.href = "checkout.php?source=buynow";
        }
      },
    });
  });
  $("#placeOrderBtn").on("click", function () {
    const phone = $('[name="phone"]').val().trim();
    const address = $('[name="address"]').val().trim();
    const method = $('[name="payment_method"]').val();

    if (!phone || !address) {
      $("#msg").html(
        '<div class="alert alert-danger">Fill Phone no.and Address !</div>',
      );
      return;
    }

    if (method === "COD") {
      $.ajax({
        url: "place_order.php",
        method: "POST",
        data: {
          phone: phone,
          address: address,
          payment_method: "COD",
          payment_id: "",
          source: source,
          quantity: $("#hiddenQty").val() || 1,
        },
        success: function (res) {
          if (res === "success") {
            window.location.href = "order_success.php";
          } else {
            $("#msg").html(
              '<div class="alert alert-danger">Something went wrong!</div>',
            );
          }
        },
      });
    } else {
      // Step 1: Razorpay Order created
      $.ajax({
        url: "razorpay_order.php",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({ amount: TOTAL_AMOUNT }),
        success: function (orderData) {
          // Step 2: Popup kholo
          const options = {
            key: RAZORPAY_KEY,
            amount: TOTAL_AMOUNT * 100,
            currency: "INR",
            name: "Yummy Restaurant",
            description: "Food Order",
            order_id: orderData.id,

            handler: function (response) {
              // Step 3: Verify karo
              $.ajax({
                url: "verify_payment.php",
                method: "POST",
                data: {
                  razorpay_order_id: response.razorpay_order_id,
                  razorpay_payment_id: response.razorpay_payment_id,
                  razorpay_signature: response.razorpay_signature,
                },
                success: function (res) {
                  if (res === "success") {
                    // Step 4: Order DB mein save karo
                    $.ajax({
                      url: "place_order.php",
                      method: "POST",
                      data: {
                        phone: phone,
                        address: address,
                        payment_method: "Razorpay",
                        payment_id: response.razorpay_payment_id,
                        source: source,
                        quantity: $("#hiddenQty").val() || 1,
                      },
                      success: function (res) {
                        if (res === "success") {
                          window.location.href = "order_success.php";
                        }
                      },
                    });
                  } else {
                    $("#msg").html(
                      '<div class="alert alert-danger">Payment not verify!</div>',
                    );
                  }
                },
              });
            },

            theme: { color: "#198754" },

            modal: {
              ondismiss: function () {
                $("#msg").html(
                  '<div class="alert alert-warning">Payment cancelled!</div>',
                );
              },
            },
          };

          const rzp = new window.Razorpay(options);
          rzp.on("payment.failed", function (response) {
            $("#msg").html(
              '<div class="alert alert-danger">Payment fail!</div>',
            );
          });
          rzp.open();
        },
      });
    }
  });
  $(document).on("click", ".foodImgClick", function () {
    const food_id = $(this).data("id");
    const name = $(this).data("name");

    $("#imgModalTitle").text(name);
    $("#imgGallery").html('<p class="text-center">Loading...</p>');

    const modal = new bootstrap.Modal(document.getElementById("imgModal"));
    modal.show();

    $.ajax({
      url: "get_food_images.php",
      method: "POST",
      data: { food_id: food_id },
      success: function (res) {
        $("#imgGallery").html(res);
      },
    });
  });
  // $('#placeOrderBtn').on('click', function () {

  //     const phone   = $('[name="phone"]').val().trim();
  //     const address = $('[name="address"]').val().trim();

  //     // Validation
  //     if (!phone || !address) {
  //         $('#msg').html('<div class="alert alert-danger">Phone and address not filled</div>');
  //         return;
  //     }

  //     $.ajax({
  //         url: 'place_order.php',
  //         method: 'POST',
  //         data: $('#placeOrderForm').serialize(),
  //         success: function (res) {
  //             if (res === 'success') {
  //                 window.location.href = '../user/order_success.php';
  //             } else {
  //                 $('#msg').html('<div class="alert alert-danger">Something went wrong!</div>');
  //             }
  //         }
  //     });

  // });
});
