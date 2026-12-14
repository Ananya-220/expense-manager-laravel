$(document).ready(function () {

    $(".toggle-password").click(function () {

        let input = $("#" + $(this).data("target"));
        let icon = $(this).find("i");

        if (input.attr("type") === "password") {

            input.attr("type", "text");

            icon.removeClass("fa-eye");
            icon.addClass("fa-eye-slash");

        } else {

            input.attr("type", "password");

            icon.removeClass("fa-eye-slash");
            icon.addClass("fa-eye");

        }

    });

});
