<?php
// batchMatrix is versatile matrix structured editor for the multi-dimenional 
// plantKpi data structure. As PlantKpi has four independent indicies, there a numerous
// ways to slide it into vector or matrix structured editable structures. This view
// can handled all 1 and 2 dimensional slicings.

// $filter           string with the plants selector as used for Plants::filter 
// $rows_ids         array with int-entities  shown as rows in the matrix edit
// $cols_ids         array with int-entities shown as columns in the matrix edit
// $row_type         char p,k,y,m for plant, kpi, year, month, respectively, to define the type of rows
// $col_type         char p,k,y,m for plant, kpi, year, month, respectively, to define the type of columns
// $plants_id        the default plants if not on the rows/cols of the matrix
// $kpi_id           the default kpi if not on the rows/cols of the matrix
// $year             the default year if not on the rows/cols of the matrix
// $years            array of years shown on filter buttons
// $month            the default month if month is not on the matrix
// $title            string with the title of the view
// $showCreateButton bool determine if inexisting Kpis receove a create button (otherwise void are generated)
// $showFilterButton bool determine if the filter button is shown
// $url              array with yii's url system; one can pass null to use default handling of url in filters 
// $topSummary       optional html content that shall be printed between headline and the matrix table
// $bottomSummary    optional html content that shall be rendered under the matrix table
// 
// @todo This view is subject to be refactored and integrated with the view batchSingleKpiByYear

/**
 * Backlog
 * - add optional display of "old value": this could be done either in a second field, or as tooltip; we 
 *   want to store the old value in a data field of the input; then we can use a JS function to control 
 *   the "changed" (colored frame) by comaing input value with the old value within this control
 * - implement the $showSummary (as in the other batch Editor)
 * - add the excel-editor like copy-paste system also for matrix values: it works for columns, but rows and matrix blocks are more tricky to do
 *   If one wants to paste a say 3x3 matrix, the challange will be to identify the 3 next columns class names such that a jquery selector in the
 *   pasteHelper() can select the required 9 cells in the row-wise sequence of the incoming excel data (which is tab and newline separated text)
 * - draft a CSS style with borderless edit cells (also to imitate excel grid editor)... partially implemented
 * 
 */

// as this view has a lot of variables, we define default parameters to simplify calling this view
$filter = $filter ?? "all";         // by default we show all active plants
$plants_id = $plants_id ?? 1;       // if not defined otherwise, we select the first plant
$year = $year ?? Pmp::currentYear;  // if year is not defined, we take the current year as basis
$years = $years ?? range(Pmp::lastYear, Pmp::lastYear+5);
$month = $month ?? 0;               // if the user did not specify a month, we use the yearly KPI mode (aka month=0)
$title = $title ?? "KPI Matrix Editor";
$showCreateButton = $showCreateButton ?? true;
$showFilterButton = $showFilterButton ?? true;
$url = $url ?? null;
$topSummary = $topSummary ?? "";
$bottomSummary = $bottomSummary ?? "";

$this->breadcrumbs = [
	'Plant KPI' => ['/PlantKpi/index'],
    'Matrix Editor'
];

if ($showFilterButton) {
    // we add some kind of auto detection to show buttons that are meaningful in the current context
    $categories = [];
    $settings = [];
    if ($showFilter ?? true) {
        $categories['filter'] = Plants::getDivisionsFilter();
        $settings['filter'] = $filter;
    }
    // // generate a list of plant names as filter instead of the division selection
    // if ($showPlantFilter) {
    //     $categories['filter'] = Plants::filterKeyValue('all', 'name', 'id', Plants::plant);
    //     $settings['filter'] = $plant_id ?? 1;
    // }
    if ($row_type != 'y' && $col_type != 'y') {
        $categories['year'] = $years;
        $settings['year'] = (int)$year;
    }

    echo CHtml::openTag('div', ['class' => 'pull-right'])."Filter ";
    Pmp::createFilterButtons($categories, $settings, false, $url);
    echo CHtml::closeTag('div');
}

echo CHtml::tag('h1', [], $title);

echo $topSummary.PHP_EOL;

echo CHtml::beginForm('', 'post', 
    ['data-excel-paste' => true],
);
// add a submit button 
$this->widget('bootstrap.widgets.TbButton', [
    'buttonType' => 'submit',
    'type' => 'primary',
    'label' => 'Update',
    'htmlOptions' => ['class' => 'pull-right']
]); 
echo CHtml::openTag('div', ['id' => 'kpimatrix', 'style' => 'zoom:100%;']);
echo CHtml::openTag('table', ['class' => 'table table-striped', 'id' => 'kpitable']);
echo CHtml::openTag('thead');
// create table header: type of rows and then the names of each column
echo CHtml::openTag('tr');
echo CHtml::tag('td', [], ['p' => 'Plant', 'y' => 'Year', 'k' => 'KPI', 'm' => 'Month'][$row_type]);
foreach ($cols_ids as $col) {
    // if the header of the column cannot be plainly rendered as for year and month, we need to look it up in the database
    if ($col_type == 'p') 
        $col = Plants::model()->findByPk($col)->name ?? "Unknown Plant";
    if ($col_type == 'k') 
        $col = Kpi::model()->findByPk($col)->name ?? "Unknown KPI";
    echo CHtml::tag('td', [], $col);
}

echo CHtml::closeTag('tr', ['style' => 'margin-top:0px; margin-bottom:0px;']);
echo CHtml::closeTag('thead').
    CHtml::openTag('tbody');
// create table body
foreach ($rows_ids as $rowCount => $row) {
    echo CHtml::openTag('tr', []);
    // if the type cannot be plainly rendered as for year and month, we need to look it up in the database
    $rowStart = $row;
    if ($row_type == 'p') 
        $rowStart = Plants::model()->findByPk($row)->name ?? "Unknown Plant";
    if ($row_type == 'k') 
        $rowStart = Kpi::model()->findByPk($row)->name ?? "Unknown KPI";
    echo CHtml::tag('td', [], $rowStart);

    // based on the settings map the rows and columns in the table to the multi-index PlantKpi 
    // attributes plants_id, kpi_id, year, and month
    if ($row_type == 'p') $plants_id = $row;
    if ($row_type == 'k') $kpi_id = $row;
    if ($row_type == 'y') $year = $row;
    if ($row_type == 'm') $month = $row;
    // create the cells in the rows
    foreach ($cols_ids as $colCount => $col) {
        // same mapping for cols
        if ($col_type == 'p') $plants_id = $col;
        if ($col_type == 'k') $kpi_id = $col;
        if ($col_type == 'y') $year = $col;
        if ($col_type == 'm') $month = $col;

        // load entry from database
        $entry = PlantKpi::model()->findByAttributes(['plants_id' => $plants_id, 'kpi_id' => $kpi_id, 'year' => $year, 'month' => $month]);
        if ($entry) {
            // render editor
            echo CHtml::tag('td', [],
                CHtml::textField("matrix[$entry->id]", sprintf("%.2f", $entry->value), [
                    'style' => 'text-align:right; width:100%;margin:0px;',
                    'oldvalue' => $entry->value,
                    'data-row' => $rowCount,
                    'data-col' => $colCount,
                ])
            );
        } else if ($showCreateButton) {
            // render kpi create button
            echo CHtml::tag('td', [],
                CHtml::tag('button',  ['class' => "btn btn-large btn-primary createBtn", 'style' => 'width:100%', 'data-plantsid' => $plants_id, 'data-kpiid' => $kpi_id, 'data-year' => $year, 'data-month' => $month], 'Create KPI')
                .CHtml::hiddenField("", "", [
                    'data-row' => $rowCount,
                    'data-col' => $colCount,
                ])  // create the hidden dummy edit to complete the matrix for paste events
            );

        } else echo CHtml::tag('td', [], ""); 

    }
    echo CHtml::closeTag('tr');
}
if (true) {   // display sum row
    echo CHtml::openTag('tr');
    echo CHtml::tag('td', [], "Sum");
    foreach ($cols_ids as $colCount => $col) {
        echo CHtml::tag('td', ['style' => 'text-align:right;'], CHtml::tag('span', [/*'class' => "col$colCount sumrow",*/ 'data-col' => $colCount, "style" => 'font-weight: bold;'], ""));
    }
    echo CHtml::closeTag('tr');
}
echo CHtml::closeTag('tbody');
echo CHtml::closeTag('table');
echo CHtml::closeTag('div');

// add a submit button 
$this->widget('bootstrap.widgets.TbButton', [
    'buttonType' => 'submit',
    'type' => 'primary',
    'label' => 'Update',
]); 
echo CHtml::endForm();

echo $bottomSummary.PHP_EOL;
?>

<?php // Yii::app()->getClientScript()->registerScriptFile("js/helpers/clipboardExcel.js");?>

<script>
    // this function changes the background of the element entity based on its 
    // change status: If the current value is different from the oldvalue (set upon loading the page)
    // the background is highlighted
    function touchChange(entity) {
        // compare current value with oldvalue and change coloring of the cell based on equality
        if (parseFloat(entity.value) != parseFloat(entity.getAttribute('oldvalue')))
                $(entity).css('background', 'rgb(210,235,255)');
            else
                $(entity).css('background', 'white');
    }

    // some more scripts from the development stage
    function getClassFromPrefix(node, prefix) { 
        let classes = $(node).attr('class').split(/\s+/); 
        // loop through all classes of the node
        for (let i = 0; i < classes.length; i++) { 
            if (classes[i].startsWith(prefix)) { 
                return classes[i]; // we return the first matching class (and ignore more matches even if they exist)
            } 
        } 
        return null; // if no class with prefix was found
    } 

    // add a helper function to compute the column
    function computeColumnSum(targetSelector, sourceSelector) {
        var sum = 0;
        $(sourceSelector).each(function() {
            sum += Number($(this).val());
        });
        $(targetSelector).html(sum);
    }

    // update the sum row of the table
    function updateColumnSum() {
        $("span").each(function() {
            var curCol = this.getAttribute('data-col');
            computeColumnSum('span[data-col='+curCol+']', 'input[data-col='+curCol+']');
        });
        $("input").each(function() {
            touchChange(this);
        });
    }

    // add some useful behaviors
    $(document).ready(function() {
        // mark input fields with a blue boarder upon change
        $('input[type="text"]').on('input', function() {
            touchChange(this);
        });
        // automatic zoom out such that the table fits in width into the page
        const parentDiv = document.getElementById('page');
        const div = document.getElementById('kpitable');
        const computedStyle = window.getComputedStyle(div);
        const widthInPixels = parseFloat(computedStyle.width);
        const parentWidthInPixels = parseFloat(window.getComputedStyle(parentDiv).width);
        const widthInPercent = (widthInPixels / parentWidthInPixels) * 100;

        div.style = "zoom:"+(100/widthInPercent)*100+"%;";

        // after loading, we compute all columns
        updateColumnSum();
    });

    // recompute table after every keystroke
    $(document).keyup(function() {
        updateColumnSum();
    });

    // the script for dispatching create KPI which is triggered by the link in the grid view.
    // if KPI generation is successful, create respective edit field inline through ajax
    jQuery(function($) {
        jQuery('body').on('click','button.createBtn', function() {
            if (true || confirm('Are you sure you want to Create a New KPI Entry?')) {
                var button = this;
                var parent = this.parentElement.parentElement;
                var cell = this.parentElement;
                var data = {
                    plants_id: this.getAttribute('data-plantsid'),
                    kpi_id: this.getAttribute('data-kpiid'),
                    year: this.getAttribute('data-year'),
                    month: this.getAttribute('data-month'),
                    value: 0
                };
                jQuery.ajax({
                    'type': 'POST',
                    'data': data,
                    'url': '/index.php?r=PlantKpi/ajaxCreate&ajax=true',
                    'cache': false,
                    'success': function(html) {
                        data = JSON.parse(html);
                        id = data.id;
                        var input = document.createElement('input');

                        input.style = "text-align: right; width: 100%";
                        input.type = "text";
                        input.value = "0.00";
                        input.name = "matrix[" + id + "]";
                        input.id = "matrix_" + id;
                        // Insert the input element into the cell
                        cell.appendChild(input);
                        // put cursor in field
                        input.focus();
                        // modify button 
                        button.remove();
                    },
                    'error': function(jqXHR, status, errorThrown ) {
                        alert("Error while create KPI was called. " + status + " " + errorThrown);
                        console.log(status, errorThrown);
                    }
                });
                return false;
            } else {
                return false;
            }
        });
    });
</script>
