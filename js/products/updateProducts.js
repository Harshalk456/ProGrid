$(document).ready(function () {
     // Adding tooltips in create product page
     addTooltip('The sum of all the Value fields in this section, has to be equal to the value of the "Yearly Booked Hours" field in the product section.', 'booked-value-label');
     
    // When a checkbox from the list changes
    $(".production-checkbox").change(function () {
        // removing the error class if it was set
        $(this).removeClass('error-checkbox');
        
        // when the checkbox is unchecked
        if (!this.checked) {
            var emptyValue = "";
            var elementId = $(this).attr("id").split("_").pop();

            // empty the inputs next to the checkbox and remove the error class
            $("#technology_year_" + elementId)
                .val(emptyValue)
                .removeClass("error");
            $("#technology_value_" + elementId)
                .val(emptyValue)
                .removeClass("error");
        }
    });

    // Action for submit button for form
    $("#update_product").click(function (event) {
        event.preventDefault();
    
        // If validation was successful and the validation for the booked hours sum is correct, submit the form
        // using "&" instead of "&&" operator to prevent short-circuit behavior and have all expressions evaluated
        if (
            validateBookedHoursInputs() === false &
            validateValueFieldsSum() === true
        ) {
            $(".value-input").removeClass("error");
            $(".year-input").removeClass("error");
            $("#products-form").submit();
        }
    });
});
