$(document).on("click", ".add-to-cart", function () {
    let pro_id = $(this).data("id");

    $.ajax({
        url: "add_to_cart.php",
        type: "POST",
        data: { pro_id: pro_id },

        success: function (response) {
            if (response.trim() === "inserted") {
                alert("Product added ✅");
            } else {
                alert("Quantity updated 🔄");
            }
        },
    });
});