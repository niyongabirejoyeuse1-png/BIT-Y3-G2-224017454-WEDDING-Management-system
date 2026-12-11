document.addEventListener("DOMContentLoaded", function () {

    const deleteButtons = document.querySelectorAll(".delete-booking");

    deleteButtons.forEach(button => {
        button.addEventListener("click", function (e) {

            if (!confirm("Delete this booking?")) {
                e.preventDefault();
            }

        });
    });

});