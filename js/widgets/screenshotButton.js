$(document).ready(function() {
    // on click of a button whose css id starts with "screenshot_"
    $("button[id^='screenshot_']").click(function() {
        // If we want to capture the page
        if (capturePage === true) {
            // In general, the structure is the same in all the application,
            // So this solution, while not abstract, will work on all pages

            // We use the same method to convert to blob as for the canvas object, however, 
            // we have to write this method twice as it does not work with html2canvas library without the promise

            // We select the third item in the page with the class "container"
            html2canvas($('.container')[2]).then((canvas) => {
                // We convert the selected div into a blob
                canvas.toBlob(function(blob) {
                    // We create a new clipboard item
                    const item = new ClipboardItem({ "image/png": blob });
                    // We write our clipboard item in the navigator clipboard
                    navigator.clipboard.write([item]);
                });
            });
        } else if (captureAttr !== '') {
            html2canvas($(captureAttr)[0]).then((canvas) => {
                // We convert the selected div into a blob
                canvas.toBlob(function(blob) {
                    // We create a new clipboard item
                    const item = new ClipboardItem({ "image/png": blob });
                    // We write our clipboard item in the navigator clipboard
                    navigator.clipboard.write([item]);
                });
            });
        } else {
            // Else, if we want to capture just the canvas element in the page
            var canvas = document.querySelector('canvas');
            // We convert the selected canvas element into a blob
            canvas.toBlob(function(blob) {
                // We create a new clipboard item 
                const item = new ClipboardItem({ "image/png": blob });
                // We write our clipboard item in the navigator clipboard
                navigator.clipboard.write([item]);
            });
        }
    });
})