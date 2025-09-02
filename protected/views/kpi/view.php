<?php
/* @var $this KpiController */
/* @var $model Kpi */

$this->breadcrumbs = array(
	'KPIs' => ['index'],
	$model->name,
);

$this->menu = array(
	array('label' => 'List KPIs','url' => ['index']),
	array('label' => 'Overview', 'url' => ['overview']),
	array('label' => 'Create KPI','url' => ['create']),
	array('label' => 'Update KPI','url' => array('update','id' => $model->id)),
	array('label' => 'Delete KPI','url' => '#','linkOptions' => array('submit' => array('delete','id' => $model->id),'confirm' => 'Are you sure you want to delete this item?')),
	array('label' => 'Manage KPIs','url' => ['admin']),
);
?>

<div class="row">
	<div class="span6">
		<h1><?php echo Pmp::getModelIconImg($this); ?> View KPI #<?php echo $model->id; ?></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', array(
			'model' => 'Kpi',
			// 'filter' => 'active=1',
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttonSize' => 'small',
			'item' => $model,
			'url' => 'Kpi/view',
		)); ?>
	</div>
</div>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'id',
		'shortname',
		'name',
		'description',
		'category',
		'unit',
		'type',
	),
)); ?>

<h2>Analysis of Datapoints</h2>
<table class="table table-striped">
<thead><tr>
	<th>Description</td>
	<th>Data</td>
</tr></thead>
<tbody>
	<tr>
		<td>Number of Data Points</td>
		<td> <?php echo PlantKpi::model()->countByAttributes(['kpi_id' => $model->id]); ?></td>
	</tr>
	<tr>
		<td>Time Range Years</td>
		<td><?php $data = CHtml::listData(PlantKpi::model()->findAllByAttributes(['kpi_id' => $model->id]), 'year', 'year');
		print_r(implode(', ',array_keys($data))); echo " (".count($data).")";?></td>
	</tr>
	<tr>
		<td>Time Range Month</td>
		<td><?php $data = CHtml::listData(PlantKpi::model()->findAllByAttributes(['kpi_id' => $model->id]), 'month', 'month');
		print_r(implode(', ',array_keys($data))); echo " (".count($data).")";?></td>
	</tr>
	<tr>
		<td>Value Range (Min)</td>
		<td><?php echo PlantKpi::model()->findByAttributes(['kpi_id' => $model->id], ['order' => 'value asc'])->formatValue ?? "N/A"; ?></td>
	</tr>
	<tr>
		<td>Value Range (Max)</td>
		<td><?php echo PlantKpi::model()->findByAttributes(['kpi_id' => $model->id], ['order' => 'value desc'])->formatValue ?? "N/A"; ?></td>
	</tr>
	<tr>
		<td>Value Range (Mean)</td>
		<td><?php echo PlantKpi::getKpiAggregation('avg',$model->id); ?></td>
	</tr>
	<tr>
		<td>First Value</td>
		<td><?php $pk = PlantKpi::model()->findByAttributes(['kpi_id' => $model->id]);
			if ($pk)
				echo $pk->formatValue;
			else
				echo "N/A";
		?></td>
	</tr>
	<tr>
		<td>Number of plants</td>
		<td><?php $data = CHtml::listData(PlantKpi::model()->findAllByAttributes(['kpi_id' => $model->id]), 'plants_id', 'plants.name');
		print_r(implode(', ',array_values($data))); echo " (".count($data).")";?></td>
	</tr>
</tbody>
</table>
