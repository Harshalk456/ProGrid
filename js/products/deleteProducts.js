$(document).ready(function () {
    // Delete booked hours entries
    $("body").on("click", "a.deleteBookedHour", function () {
        var siblings = $(this).parent().siblings();
        var value = this.attributes.targetid.value;

        if (confirm("Are you sure you want to delete this Booked Hour?")) {
            jQuery.ajax({
                type: "POST",
                data: {},
                url: "/index.php?r=BookedHours/delete&ajax=true&id=" + value,
                cache: false,
                success: function (html) {
                    // empty all the inputs on the same row
                    siblings.find("input").val("");
                    // uncheck the checkbox on the same row
                    siblings.first().children().prop("checked", false);
                },
                error: function (jqXHR, status, errorThrown) {
                    alert(
                        "Error while deleting element. " +
                            status +
                            " " +
                            errorThrown
                    );
                },
            });

            return false;
        } else {
            return false;
        }
    });
});
