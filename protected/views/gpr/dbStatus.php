<?php
/* @var $this GprController */
/* @var $data nested array with data to be rendered  */

$this->breadcrumbs = [
	'GPR' => ['index'],
	'DB Status',
];

echo CHtml::tag('h1',[], 'Status of Local GPR Databases');
?>

<h2>Raw Data Zone</h2>
<div class="row-fluid">
	<div class="span4 chart" style="height:160px;">
		<h2>Number of Items</h2>
		<p>All Items in Table Gprraw:</p>
		<?php echo number_format(Gprraw::model()->count("")); ?>
	</div>
	<div class="span4 chart">
        <h2>Distinct Field Values</h2>
        <?php
        foreach (['VType', 'layerid', 'layer', 'dirindir', 'Curr', 'kpi', 'year', 'month', 'status' ] as $field) {
            $items = Gprraw::model()->findAll(['select' => $field, 'distinct' => true]);
            $cnt = count($items);           
            echo CHtml::tag('li', [], "$field: $cnt");
            // break;
        }
        ?>
	</div>
	<div class="span4 chart">
	</div>
</div>
<h2>Raw Layer Zone</h2>
<div class="row-fluid">
	<div class="span4 chart" style="height:160px;">
		<h2>Number of Items</h2>
		<p>All Items in Table layerraw:</p>
		<?php echo number_format(Layerraw::model()->count("")); ?>
	</div>
	<div class="span4 chart">
        <h2>Distinct Field Values</h2>
        <?php
        foreach (['name' ] as $field) {
            $items = Layerraw::model()->findAll(['select' => $field, 'distinct' => true]);
            $cnt = count($items);           
            echo CHtml::tag('li', [], "$field: $cnt");
            // break;
        }
        ?>
	</div>
	<div class="span4 chart">
	</div>
</div>

<h2>Extracted GPR KPI</h2>
<div class="row-fluid">
	<div class="span4 chart" style="height:160px;">
		<h2>Number of Items</h2>
		<p>All Items in Table GprKpi</p>
		<?php echo number_format(GprKpi::model()->count("")); ?>
	</div>
	<div class="span4 chart">
        <h2>Distinct Field Values</h2>
        <?php
        foreach ([] as $field) {
            $items = GprKpi::model()->findAll(['select' => $field, 'distinct' => true]);
            $cnt = count($items);           
            echo CHtml::tag('li', [], "$field: $cnt");
            // break;
        }
        ?>
	</div>
	<div class="span4 chart">
	</div>
</div>

<h2>Extracted GPR Layer</h2>
<div class="row-fluid">
	<div class="span4 chart" style="height:160px;">
		<h2>Number of Items</h2>
		<p>All Items in Table GprKpi</p>
		<?php echo number_format(Layer::model()->count("")); ?>
	</div>
	<div class="span4 chart">
        <h2>Distinct Field Values</h2>
        <?php
        foreach (['plants_id', 'level', 'dirindir'] as $field) {
            $items = Layer::model()->findAll(['select' => $field, 'distinct' => true]);
            $cnt = count($items);           
            echo CHtml::tag('li', [], "$field: $cnt");
            // break;
        }
        ?>
	</div>
	<div class="span4 chart">
	</div>
</div>

<h2>Processes GPR Entries</h2>
<div class="row-fluid">
	<div class="span4 chart" style="height:160px;">
		<h2>Number of Items</h2>
		<p>All Items in Table GPR</p>
		<?php echo number_format(Gpr::model()->count("")); ?>
	</div>
	<div class="span4 chart">
        <h2>Distinct Field Values</h2>
        <?php
        foreach ([ 'layer_id', 'gprkpi_id', 'year', 'month'] as $field) {
            $items = Gpr::model()->findAll(['select' => $field, 'distinct' => true]);
            $cnt = count($items);           
            echo CHtml::tag('li', [], "$field: $cnt");
            // break;
        }
        ?>
	</div>
	<div class="span4 chart">
	</div>
</div>

<h2>Show Layer Structure mapped to ProGrids plants</h2>
<?php
    $plants = Plants::model()->findAll(Plants::filter('all', Plants::plant));
    foreach ($plants as $plant) {
        echo CHtml::tag('li', [], "<b>$plant->id: $plant->name</b>");
        // lookup all layers of the plant
        $layers = Layer::model()->findAllByAttributes(['plants_id' => $plant->id]);
        foreach ($layers as $layer) {
            echo CHtml::tag('li',  [], "$layer->layer_id, $layer->name, $layer->level");
        }
    }
?>