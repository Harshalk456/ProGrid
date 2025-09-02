$(document).ready(function () {
    // Delete capex projects and associated budget entries
    $("body").on("click", "a.delete-capex-project", function () {
        if (confirm("Are you sure you want to delete this Capex Project and all its associated Budget entries?")) {
            var parent = $(this).closest('tr');

            jQuery.ajax({
                type: "POST",
                data: {},
                url: "/index.php?r=CapexProjects/delete&ajax=true&id=" + this.attributes.targetid.value,
                cache: false,
                success: function () {
                    parent.remove();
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