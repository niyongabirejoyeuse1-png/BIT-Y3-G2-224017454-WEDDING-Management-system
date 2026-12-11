document.addEventListener("DOMContentLoaded", function () {

    const deleteButtons = document.querySelectorAll(".delete-couple");

    deleteButtons.forEach(button => {
        button.addEventListener("click", function (e) {

            if (!confirm("Are you sure you want to delete this couple?")) {
                e.preventDefault();
            }

        });
    });

});