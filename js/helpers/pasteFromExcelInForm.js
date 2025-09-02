$(document).ready(function () {
    // On paste blocks inside tags like div, form, etc. that are marked with the custom data-excel-paste attribute
    // all input field will trigger this event handler. (textfields are excluded from accepting the paste event as these
    // fields are expected to absorb multi line content with line breaks inside the element).
    // The handler customizes the behavior of the paste event such, that excel formatted clipboard values are 
    // distributed from the input where the paste was placed to
    // the next elements. Excel-formatted clipboard means that the cells (columns) within a row are separated by the 
    // tabulator \t whitespace and rows (new lines) are detected from "\n"
    // however, the affected target items 
    // are goverend by the iterator
    // Usage: To enable excel paste support, add the custom data tag "data-excel-paste" to the a parent tag such 
    // as the form or an enclosing div element. To enable support for matrix pasting in larger grids, you need to
    // mark the target input tags with the "coordinates" of rows and columns, namely each inputs needs unique values
    // for data-row and data-col attribute where identical values identify all cells that are logically a row or 
    // column respectively. Example
    // <form data-excel-paste="true">
    //   <input data-row="1" data-col="1"/> <input data-row="1" data-col="2"/> <br>
    //   <input data-row="2" data-col="1"/> <input data-row="2" data-col="2"/>
    // </form>
    $('[data-excel-paste] input').on("paste", function (e) {
        // Getting the data that is being pasted from the clipboard
        var source = e.originalEvent.clipboardData;
        // Getting the data that is being pasted from the clipboard as text
        var data = source.getData("Text");
        
        // if the following query delivers more than one result, the inputs are marked with selectors for row, col pasting
        if ($('[data-excel-paste] input[data-row],[data-excel-paste] input[data-col]').length > 0) {
            console.log("col/row data system is active. We try to use it");
            // count the number of rows (from distinct values in the respective field)
            items = []; 
            $('[data-col]').each(function() {
                items[$(this).attr('data-col')] = true; 
            });
            rowOffset = items.length;

            // list all inputs we want to tackel
            var listItems = $('[data-excel-paste] input');
    
            // Get the offset (index) of the specific element within the list
            var offset = listItems.index(this);

            xls = isProperExcel(data);
            // console.log("Test the clipboard data", xls);
            if (!xls[0]) {
                console.log("Checked for proper excel clipboard but failed. Stopping special treatment and continue with default paste mode");
                return;
            }

            for (x=0; x < xls[2]; x++) {
                for (y=0; y < xls[1]; y++) {
                    // this look now runs over the items
                    listItems.eq(offset + x + y*rowOffset).val(xls[3][x+y*[xls[2]]]); //.css('{color:red}');
                }
            }
            e.preventDefault();
            return;
        }

        // The start of the input rows, is the input it is pasted in
        var start = $(this);

        if (data.length > 0) {
            if ((data.indexOf("\t") > -1) || (data.indexOf("\n") > -1)) {
                // Strip all new line tags from values
                var columns = data.split("\n");
                // We process each value
                $.each(columns, function () {
                    // excel content ends with an empty line (as the)
                    if (this == "") 
                        return;
                    // we strip all the tab values from the data
                    var values = this.split("\t");
                    // for each value
                    $.each(values, function () {

                        // we paste in input fields starting with start
                        start.val(this);

                        // if next input/textarea after start does not exist
                        if (start.parent().next().find('input').first().length > 0 
                        || start.parent().next().find('textarea').first().length > 0 ) {
                            start = start.parent().next().find('input, textarea').first();
                        } else {
                            // Search for it on the next row
                            start = start.parent().parent().next().find('input, textarea').first();
                        } 
                    }); 
                });

                e.preventDefault();
            }
        }
    })
})


// try to read the text content from the clipboard. we expect, data is coming from excel 
// so we try to break it respectively into parts if possible
// return an array with what we get from analyzing the content
// [valid, rowCnt, colCnt, dataList] where
// valid is boolean if the function judges the data be valid excel data to be pasted
// rowCnt are the number of rows 
// colCnt are the number of columns
// dataList is a plain array of rowCnt times colCnt entries 
function isProperExcel(data) {
	var rowCnt = 0;
	var colCnt = 0;
	var valid = true;
	let dataList = [];
	// parse the newline and tabulator separated string
	// break down string to array of rows
	var rows = data.split("\n");
	rowCnt = rows.length-1;
	if (rowCnt > 0) {
		colCnt = rows[0].split("\t").length;
	}

	// we can do somthing with each row if the pasted data was a range coming from excel
	i = 0;

	for (var y in rows) {
		if (y >= rowCnt)
			break;
		let cells = rows[y].split("\t");
		// if the length of any rows is different from the first, 
		// the data area is not rectangular and therefore not valid
		if (cells.length != colCnt) 
			valid = false;
		// store the length of the longest row
		if (cells.length > colCnt) {
			colCnt = cells.length;
		}

		// check if the content to be inserted is nonempty and if we did not reach the end of the input controls
		for (var x in cells) {
			// in this simple version we only insert the first column, if multiple columns were generated
			dataList.push(purifyExcelCells(cells[x]));
		}
	}

	return [valid, rowCnt, colCnt, dataList];
}

/* This helper function removes data formatting from excel cells such as € and $ from a string
 * Also it removes training "\r" in the string
 */
function purifyExcelCells(data)
{
	// remove currency symbols from the end of the string
	if (data.endsWith(' €') || data.endsWith(' $'))
		data = data.slice(0, data.length-2);
	if (data.endsWith('\r'))
		data = data.slice(0, data.length-1);
	return data;
}

/* Helper function to copy an elements from HTML to the clipboard
 * @param el html dom element to be copied; we expect this element to be a table
 */
function copyToClipboard(el) {
	var body = document.body, range, sel;
	if (document.createRange && window.getSelection) {
		range = document.createRange();
		sel = window.getSelection();
		sel.removeAllRanges();
		try {
			range.selectNodeContents(el);
			sel.addRange(range);
		} catch (e) {
			range.selectNode(el);
			sel.addRange(range);
		}
	} else if (body.createTextRange) {
		range = body.createTextRange();
		range.moveToElementText(el);
		range.select();
	}
	// copy the selected element to clipboard
	document.execCommand("Copy");
	// remove the selection
	sel.removeAllRanges();
}

/* this function copies the content of all tables rows into the clipboard.
 * The newly build table is purified before transfer
 * the formatting is generated such that pasting should be work smoothly with Excel
 * @remark For the time being, the function is only bound to two very specific and seldomly used
 * tables although other tables could benefit from the copy function.
 * @todo Improve the parameterization of this function to better adopt to different situations.
 * by using data-tags, the selectors to can be much smarter in copying from the right tables with
 * minimal adoptions to the php/html code of the pages
 */
function copyTableToClipboard() {
    text = "<html"+"><body"+"><center"+"><table>";
    // export the column header
    $('table > thead > tr').each(function(e) {
        text += "<tr>";
        $(this).children('th').each(function() { 
            text += '<td>' + this.innerText.trim() + '</td>';
        });
        text += "</tr>";
    });    
    // walk through all data cells in table by rows (tr) and its respecitve cells (td)
    $('table > tbody > tr').each(function(e) {
        text += "<tr>";
		// extract the content of the cell
        $(this).children('td').each(function() {             
            // for German users we execute a string transformation on numbers to map 
            // english number format to german format mainly for using in (German) Excel
            if (navigator.language=='de-DE' && this.innerText.trim().match('[^0-9\-\. ]') == null) {
                    text += '<td>' + this.innerText.trim().replaceAll('.',',') + '</td>';
            } else {
                // for non German clients we can simple insert the trimmed content of the cell
                text += '<td>' + this.innerText.trim() + '</td>';
            }
        });
        text += "</tr>";
    });
    text+= "</table"+"></center"+"></body"+"></html>";

    // copy the content into the clipboard by means of a hidden textfield
    const el = document.createElement('textarea');
    el.value = text;
    document.body.appendChild(el);
    el.select();
    document.execCommand('copy');
    document.body.removeChild(el);
}