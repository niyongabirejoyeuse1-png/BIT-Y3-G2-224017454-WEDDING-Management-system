document.addEventListener("DOMContentLoaded", function () {

    const deleteButtons = document.querySelectorAll(".delete-vendor");

    deleteButtons.forEach(button => {
        button.addEventListener("click", function (e) {

            if (!confirm("Delete this vendor?")) {
                e.preventDefault();
            }

        });
    });

});