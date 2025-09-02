<?php
/* @var $this ProjectsController */

$this->breadcrumbs = [
	'Projects' => ['index'],
    'COGS Manufacturing Program'
];

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this)." COGS Manufacturing - Dashboard"; ?></h1>

<style>
/* all tiles have the same heights and are displayed with centered content */ 
div.chart {text-align: center; height:160px;}
</style>

<div class="row-fluid">
	<div class="span4 chart" style="height:160px;">
		<h2>New Project</h2>
		<p>Start new COGS Project</p>
		<?php echo CHtml::link('Create ', ['/projects/create', 'projects_types_id' => 9], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
	<div class="span4 chart">
		<h2><?php echo number_format(Projects::model()->count(['with' => 'plant', 'condition' => 'plant.active=1 AND projects_types_id=9 AND doi<5']), 0); ?></h2>
		<p>Ongoing Projects</p>
		<p><?php echo CHtml::link('Browse', ['/projects/list', 'type' => 9, 'maxdoi' => 4], ['class' => 'btn-sm btn-progrid-secondary']); ?></p>
	</div>
	<div class="span4 chart">
		<h2>Gantt</h2>
		<p>See program timeline</p>
		<?php echo CHtml::link('Gantt ', ['/projects/gantt', 'type' => 9], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
</div>
<br>
<div class="row-fluid">
	<div class="span4 chart" style="height:160px;">
		<h2>Browse COGS Projects</h2>
		<p>See all <b><?php echo number_format(Projects::model()->count(['with' => 'plant', 'condition' => 'plant.active=1 AND projects_types_id=9']), 0); ?></b>
        project</p>
		<?php echo CHtml::link('Browse ', ['/projects/list', 'type' => 9], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
	<div class="span4 chart">
		<h2>Target Setting</h2>
		<p>Edit the COGS targets</p>
		<p><?php echo CHtml::link('Edit', ['/plantkpi/cogstargets'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p>
	</div>
	<div class="span4 chart">
		<h2>Saving Dashboard</h2>
		<p>Progress Heatmap</p>
		<?php echo CHtml::link('Savings ', ['/plants/savingsLx', 'project_types' => '[9]'], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
</div>
<br>

<h2>Latest Projects in COGS Program</h2>
<?php $dp = new CActiveDataProvider('Projects', [
		'criteria' => [
            'condition' => 'projects_types_id=9',
			'order' => 'id desc',
		],
		'pagination' => ['pageSize' => 10,],
	]);
	$this->widget('bootstrap.widgets.TbGridView', [
        'id' => 'projects-grid',
        'dataProvider' => $dp,
        'type' => 'striped',
        'pager' => [ // customize the pager control
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
            'displayFirstAndLast' => true,
		],
		'template' => '{items}',
        'columns' => [
            'plant:linkView',
			[
				'name' => 'Project Name',
				'value' => function($data){ echo CHtml::link($data->name, ["projects/view", "id" => $data->id]); },
			],
			'doi',
            'projectsTypes.name:text:Type',
            'change_date',
            'start_date',
		],
    ]);
?>
