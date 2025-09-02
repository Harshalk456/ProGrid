<?php
// this view is a spin off from batchMatrix with similar interface but design for pure view (without editing)

// batchMatrix is versatile matrix structured viewer for the multi-dimenional 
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


// as this view has a lot of variables, we define default parameters to simplify calling this view
$filter = $filter ?? "all";         // by default we show all active plants
$plants_id = $plants_id ?? 1;       // if not defined otherwise, we select the first plant
$year = $year ?? Pmp::currentYear;  // if year is not defined, we take the current year as basis
$years = $years ?? range(Pmp::lastYear, Pmp::lastYear+5);
$month = $month ?? 0;               // if the user did not specify a month, we use the yearly KPI mode (aka month=0)
$title = $title ?? "KPI Matrix View";
$showFilterButton = $showFilterButton ?? true;
$url = $url ?? null;
$topSummary = $topSummary ?? "";
$bottomSummary = $bottomSummary ?? "";

$this->breadcrumbs = [
	'Plant KPI' => ['/PlantKpi/index'],
    'Matrix Editor'
];

if (UserIdentity::hasRole(['superadmin'])) { // show the fully self configuration options as a form

    $year = $_GET['year'] ?? $year;
    $kpi_id = $_GET['kpi_id'] ?? $kpi_id;
    $plants_id = $_GET['plants_id'] ?? $plants_id;
    $col_type = $_GET['col_type'] ?? $col_type;
    $row_type = $_GET['row_type'] ?? $row_type;
    // if (isset($_GET['years'])) $years = json_decode($_GET['years']);
    if (isset($_GET['cols_ids'])) $cols_ids = json_decode($_GET['cols_ids']);
    if (isset($_GET['rows_ids'])) $rows_ids = json_decode($_GET['rows_ids']);

    echo CHtml::openTag('div');
        $form = $this->beginWidget('CActiveForm', array(
            'id' => 'kpimatrix-form',
            'method' => 'GET',
            'action' => $this->createUrl($url ?? 'plantKpi/kpiMatrix'),
            'enableAjaxValidation' => false,
        ));
        echo CHtml::openTag('div', ['class' => 'row']);
            echo CHtml::tag('div', ['class' => 'span5'], CHtml::tag('h2', [], "Super Admin Free Configuration Panel"));
            echo CHtml::tag('div', ['class' => 'pull-right'], CHtml::link('Reset', ['plantKpi/kpiMatrix'], ['class' => 'btn']));
            $this->widget('bootstrap.widgets.TbButton', array(
                'buttonType' => 'submit',
                'type' => 'primary',
                'label' => 'Set',
                'htmlOptions' => ['class' => 'pull-right']
            ));
        echo CHtml::closeTag('div');
        // echo CHtml::openTag('div', ['class' => 'row-fluid']);
            echo CHtml::openTag('div', ['class' => 'row-fluid']);
                echo CHtml::tag('div', ['class' => 'span4'], "Year:".CHtml::textField('year', $year, ['class' => 'xspan3']));
                echo CHtml::tag('div', ['class' => 'span4'], "KPI:".CHtml::textField('kpi_id', $kpi_id, ['class' => 'xspan3']));
                echo CHtml::tag('div', ['class' => 'span4'], "Plant:".CHtml::dropDownList('plant', $plants_id, Plants::filterKeyValue("all", 'id', 'name', Plants::plant), ['class' => 'xspan3'])); 
            echo CHtml::closeTag('div');
            echo CHtml::openTag('div', ['class' => 'row-fluid']);
                echo CHtml::tag('div', ['class' => 'span4'], "Columns:".CHtml::dropDownList('col_type', $col_type, ['p' => 'Plant', 'k' => 'KPI', 'y' => 'Year', 'm' => 'Month'], ['class' => 'span3x']));
                echo CHtml::tag('div', ['class' => 'span8'], "Col IDs:".CHtml::textField('cols_ids', json_encode($cols_ids), ['class' => 'span6x'])); 
            echo CHtml::closeTag('div');
            echo CHtml::openTag('div', ['class' => 'row-fluid']);
                echo CHtml::tag('div', ['class' => 'span4'], "Rows:".CHtml::dropDownList('row_type', $row_type, ['p' => 'Plant', 'k' => 'KPI', 'y' => 'Year', 'm' => 'Month'], ['class' => 'span3x']));
                echo CHtml::tag('div', ['class' => 'span8'], "Row IDs:".CHtml::textField('rows_ids', json_encode($rows_ids), ['class' => 'span6x'])); 
            echo CHtml::closeTag('div');
        // echo CHtml::closeTag('div');

        $this->endWidget();
    echo CHtml::closeTag('div');
}

if ($showFilterButton) {
    // we add some kind of auto detection to show buttons that are meaningful in the current context
    $categories = [];
    $settings = [];
    if ($showFilter ?? true) {
        $categories['filter'] = Plants::getDivisionsFilter();
        $settings['filter'] = $filter;
    }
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
            echo CHtml::tag('td', ['style' => 'text-align:right;'], $entry->formatValue);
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

echo $bottomSummary.PHP_EOL;
?>

<script>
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

    });
</script>
