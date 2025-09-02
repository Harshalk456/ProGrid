/** This script(s) is a helper to copy from Excel to a series of input fields. The scenario is in generally
 *  complicated and full of special cases.
 *  Copying a rectangular grid of cells from Excel to Clipboard (and receiving the data from the clipboard as text)
 *  generates a string, listing cells row-wise with \t (tabulator) seperating the coulmns and \n (new lines) 
 *  seperating the rows.
 *  In HTML there is no native grid, therefore (in this example) we create a list of all input (textfield) elements
 *  The script mainly deals with finding the first input and distributing what is found from excel to the next cells
 *  If one wants to handle multiple columns, one needs to know the structure in HTML and add more code
 *  to analyze the structure (size of rectangle) coming from Excel.
 * 
 *  Approch for implementation
 *  - one can catch the paste event when transfering data from excel through clipboard to an html INPUT tag
 *  - in text mode, the excel data can be structure with two neted split commands, firstly getting lines, and then
 *    single cells
 */


 /* Helper function that determines for content (a string from the clipboard, exported by excel or similar format)
  * the structure, especially number of rows and columns.
  */
function analyze(content) {
	// determine the size of the clipboard content
	lines = content.split("\n");
	rows = lines.length;
	header = lines[0].split("\t");
	cols = header.length;
	console.log("Content has ", rows, " rows and ", cols, " columns");

	res = [];
	/// convert the tab and newline seperated string to a nested array
	console.log("Raw data:", lines, header);
	for (i=0; i<lines.length; i++) {
		res.push(lines[i].split("\t"));
	}

	console.log("Result: ", res);
	console.log(res[5][1]);

	return res;
}


/**
 * @param e the event of the paste event
 * @param targetselector a string used as jQuery selector to get the target inputs to write to
 * 		  this can be 'input' to write to all <input> tags or e.g. 'input colA' to write to selet
 * 		  all input elements with class colA, where the php view prepare a subset of inputs to be
 * 		  identified by this class name.
 */
function pasteHelper(e, targetselector) {
	// we return true if the data in the clipboard cannot be read in plain text format from the clipboard
	if (e.originalEvent.clipboardData.types.indexOf('text/plain') < 0)
		return true;	// returning true means that this handler does not do something with the data

	// find the insert position amongst the input controlls
	var inputs = $(targetselector);
	for (pos = 0; pos < inputs.size(); pos++) {
		// identify the element to which the content is pasted
		if (e.currentTarget == inputs[pos]) {
			// console.log('Found '+parent.name+" at list position " + i);
			break;
		}
	}

	if (pos == inputs.size())
		return true;

	// load the actual data as text from the clipboard
	var data = e.originalEvent.clipboardData.getData('text');

	// if (!isProperExcel(data))
	// 	return true;
	
	var rows = data.split("\n");
	// we can do somthing with each row if the pasted data was a range coming from excel
	i = 0;
	for (var y in rows) {
		// console.log(y);
		// console.log("Row." + y + ": " + rows[y]);

		// check if the content to be inserted is nonempty and if we did not reach the end of the input controls
		if (rows[y] != "" && pos+i < inputs.length) {
			// in this simple version we only insert the first column, if multiple columns were generated
			cells = rows[y].split("\t");
			inputs[pos+i].value = purifyExcelCells(cells[0]);
		}
		i++;
	}
	
	// this override pasting the original value into the field (as this handler changes the behavior)
	e.preventDefault();
	e.stopImmediatePropagation();		// perhaps this stops the default
	return false;	
}

