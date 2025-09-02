 $(document).ready(function () {
    // On click of the widget button, for which the css class name is set to begin with "copyExcel"
    $("button[class^='copyExcel_']").each(function () {
        // Identify the exact button which was clicked, as there can be multiple buttons in the page
        $(this).click(function() {
            // The widget extends the Cportlet class, so the button will always be nested inside
            // 2 divs. Then, we search for the grandparent's sibling and try to find a table
            // this works when the table is rendered through a widget, as the widget is always nested inside a div
            var table = $(this).parent().parent().siblings().find('.table').prop('outerHTML');

            // Since not all tables are rendered through widgets, this case catches the table when it is 
            // rendered simply as a <table></table>, with a CSS Class of "table"
            if (table === undefined) {
                var table = $(this).parent().parent().siblings('.table').prop('outerHTML');
            }

            // Create a new Blob object and store the table data in it
            const blob = new Blob([table], { type: "text/html" });

           // Copy data to clipboard object
           navigator.clipboard.write([new ClipboardItem({ [blob.type]: blob })]);
        })
    });
})