<?php
/* @var $this ProjectsController */

$this->breadcrumbs = [
	'Projects',
];

$this->getMenu();
?>

<div class="pull-right">
	Filter
	<?php

	Pmp::createFilterButtons([
		'filter' => Plants::getDivisionsFilter(),
		'type' => []
	], ['filter' => $filter, 'type' => $type], false, 'projects/list');	 

	// create the dropdown for tags
	$opts = CHtml::listdata(ProjectsTags::model()->findAll(), 'tag', 'tag' );
	Pmp::createFilterButtons([
		'tag' => $opts
	], null, true, 'projects/list');

	// @TODO: Make this a dropdown menu and pass division/division identificaiton code; 
	//        moreover, we also need to revise the controller code to properly configure the data provider 
	$buttons = [];
	$buttons[] = ['label' => 'all', 'url' => ['projects/list', 'filter' => $filter]];
	foreach (ProjectsTypes::model()->findAll() as $project_type)
		$buttons[] = ['label' => $project_type->name, 'url' => ['projects/list', 'filter' => $filter, 'type' => $project_type->projects_types_id]];

	$this->widget('bootstrap.widgets.TbButtonGroup', [
		'size' => 'small',
		'type' => 'null',
		'htmlOptions' => ['class' => 'filter-btn'],
		'buttons' => [
			[
				'label' => 'Type',
				'items' => $buttons,
			]
		],
	]); 
	?>
</div>

<h1><?php echo Pmp::getModelIconImg($this)." Project"; ?></h1>
<style>
/* all tiles have the same heights and are displayed with centered content */ 
div.chart {text-align: center; height:160px;}
</style>

<div class="row-fluid">
	<div class="span4 chart" style="height:160px;">
		<h2>New Project</h2>
		<p>Start productivity, digitalization or automation Project</p>
		<?php echo CHtml::link('Create ', ['/projects/create'], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
	<div class="span4 chart">
		<h2><?php echo number_format(Projects::model()->count(['with' => 'plant', 'condition' => 'plant.active=1 AND doi<=3']), 0); ?></h2>
		<p>Ongoing Projects</p>
		<p><?php echo CHtml::link('Analyze portfolio', ['/projects/analyze'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p>
	</div>
	<div class="span4 chart">
		<h2><?php
			$dp = new CActiveDataProvider(Plants::model()->active());
			$res = Projects::computeSavings($dp);
			echo number_format($res['potential_by_year'] / 1e6, 2); ?> Mio.€
		</h2>
		<p>Savings Productivity</p>
		<p><?php echo CHtml::link('Saving Dashboard', ['/plants/savingsLx'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p>
	</div>
</div>
<br>
<div class="row-fluid">
	<div class="span4 chart">
		<h2>Project</h2>
		<p>Administrate projects</p>
		<?php echo CHtml::link('Manage ', ['/projects/admin'], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
	<div class="span4 chart">
		<h2>Gantt</h2>
		<p>See project timeline</p>
		<?php echo CHtml::link('Gantt ', ['/projects/gantt'], ['class' => 'btn-sm btn-progrid-secondary']); ?>
	</div>
	<div class="span4 chart">
		<h2>Approval</h2>
		<p>Request or Inspect DoI Approval</p>
		<p><?php echo CHtml::link('Manage', ['/projects/approvaladmin'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p>
	</div>
</div>

<br>
<div class="form"> <!-- Search field -->
	<?php
		$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', [
			'id' => 'projects-form',
			'enableAjaxValidation' => false,
			'action' => Yii::app()->createUrl('projects/search'), // <-- this is a custom action, as implemtnation creating shall be handled by ImplementationController
			'htmlOptions' => ['class' => 'form-inline'],
		]);
	?>
	<label for="projects">Search in Project Database</label>
	<input name="projects" id="projects" type="text" class="span4" 
		data-provide="typeahead" data-items="8" autocomplete="off"
		data-source="" ></input>
	<?php $this->widget('bootstrap.widgets.TbButton', [
		'buttonType' => 'submit',
		'label' => 'search',
		'htmlOptions' => ['class' => 'btn btn-progrid-search'],
	]);?>
	<?php $this->endWidget(); ?>
</div><!-- form -->

<h2>Latest Projects</h2>
<?php $dp = new CActiveDataProvider('Projects', [
		'criteria' => [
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
