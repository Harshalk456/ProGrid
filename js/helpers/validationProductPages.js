/**
 * Validates that the sum of the Yearly Booked hours field
 * is equal to the sum of the individual booked hours values
 *
 * @return bool
 */
var validateValueFieldsSum = function () {
    var totalBookedHoursValue = 0;

    var errorDiv = $("<div/>", {
        class: "errorSummary booked-hours-error",
        text:
        'The sum for all the "Value" fields in the "Booked hours per destination" section, and "Yearly Booked Hours per Production Technology" section, has to be equal to the value of the "Yearly Booked Hours" field.',
    });

    // Take each booked hours value field
    $("input[id^='technology_value_']").each(function () {
        //check if the fields have value and sum them up
        if (parseInt($(this).val()) > 0) {
            totalBookedHoursValue =
                parseInt($(this).val(), 10) + totalBookedHoursValue;
        }
    });

    // if the value is not zero and the values don't match
    if (totalBookedHoursValue !== 0 &&
        totalBookedHoursValue !== parseInt($("#Products_yearly_booked_hours").val(), 10)
    ) {
        // insert error div in DOM
        if (!$(".booked-hours-error")[0]) {
            errorDiv.insertAfter(".note");
        }

        // scroll page to error div
        $("html, body").animate(
            {
                scrollTop: $(".breadcrumbs").offset().top,
            },
            1500
        );

        return false;
    }
    
    return true;
};

/**
 * Method used to validate the year and value inputs
 * after specific rules
 *
 * @return bool
 */
var validateBookedHoursInputs = function () {
    var validationFailed = false;

    // if any checkbox is checked, validate input fields
    $(".production-checkbox").each(function () {
        // get the database id of the current element by subtracting it from the id attribute
        var elementId = $(this).attr("id").split("_").pop();

        // if the checkbox is checked, validate the adjacent input fields
        if (this.checked) {
            // validate year input to have 4 digits, to be numeric, and to have a value
            if (
                $("input#technology_year_" + elementId).val().length === 0 ||
                !$.isNumeric($("input#technology_year_" + elementId).val()) ||
                $("input#technology_year_" + elementId).val().length !== 4
            ) {
                $("#technology_year_" + elementId).addClass("error");
                validationFailed = true;
            } else {
                $("#technology_year_" + elementId).removeClass("error");
            }

            // validate value field to have value, and to be numeric
            if (
                $("input#technology_value_" + elementId).val().length === 0 ||
                !$.isNumeric($("input#technology_value_" + elementId).val())
            ) {
                $("#technology_value_" + elementId).addClass("error");
                validationFailed = true;
            } else {
                $("#technology_value_" + elementId).removeClass("error");
            }
        } else if (
            $("input#technology_year_" + elementId).val().length !== 0 ||
            $("input#technology_value_" + elementId).val().length !== 0
        ) {
            $(this).addClass("error-checkbox");
            validationFailed = true;
        }
    });

    return validationFailed;
};

/**
 * Method used to check if the quantity and value fields
 * related to the destination functionality, are populated
 * 
 * @param fieldClass string
 * 
 * @return bool
 */
var checkFieldsForValue = function (fieldClass) {
    var isEmpty = true;

    $('.' + fieldClass).filter(function () {
        if (this.value !== "") {
            isEmpty = false;

            return isEmpty;
        }
    });

    return isEmpty;
};
