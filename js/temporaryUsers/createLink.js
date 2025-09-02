$(document).ready(function () {
    
    // copying the link text to the clipboard when the button is being clicked
    $('#copy_link').click(function(){
        // creating a temporary input to store the value
        var $temp = $("<input>");
        // appending the temporary input to the body of the page
        $("body").append($temp);
        // storing the value in the input
        $temp.val($('#access_link').text()).select();
        // copying value to clipboard
        document.execCommand("copy");
        // deleting temporary element
        $temp.remove();
    })
});
 