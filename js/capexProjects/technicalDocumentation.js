$(document).ready(function () {
    $('#add-technical-docs').click(function (event) {
        event.preventDefault();
      
        // If the input field has value
        if ($('.technical-documentation input:last').val() !== '') {
            // If the error message is displayed, we remove it
            if ($('#documentation-empty-message').length > 0) {
                $('#documentation-empty-message').remove();
            }

            // Get input number from name
            var inputName = $('.technical-documentation input:last').attr("name").split("]")[1];
            var elementId = parseInt(inputName.replace("[", "")) + parseInt(1);

            // Generate a new input
            var inputDocumentation = $("<input/>", {
                name: 'CapexProjects[documentation_url][' + elementId + ']',
                class: 'span12',
                type: 'text',
            });

            // append input in div
            inputDocumentation.insertAfter($('.technical-documentation input:last'))
        } else {
            // if the input field has no value
            if ($('#documentation-empty-message').length === 0) {
                // display an error paragraph telling the user to fill in the field
                var errorMessage = $("<p/>", {
                    class: 'alert alert-error',
                    id: 'documentation-empty-message',
                    text: 'Please add a value in the field.',
                });
    
                errorMessage.insertAfter($('.technical-documentation input:last'))
            }
        } 
    })
});