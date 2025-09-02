$(window).scroll(function() {
    var height = $(window).scrollTop();

    if (height > 100) {
        $('#scroll-top').show();
    } else {
        $('#scroll-top').hide();
    }
});

$(document).ready(function() {

    $("#scroll-top").click(function(event) {
        event.preventDefault();
        $("html, body").animate({ scrollTop: 0 }, "slow");

        return false;
    });
});