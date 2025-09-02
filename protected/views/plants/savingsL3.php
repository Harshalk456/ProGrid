<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Projects' => ['/projects'],
	'Savings Global' => ['plants/savingsL1'],
	'Savings Division' => array('plants/savingsL2','filter' => $model->divisionname),
	$model->name,
);

$this->getMenu();

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

?>

<div class="pull-right">
	<?php $this->widget('bootstrap.widgets.TbButtonGroup', array(
		'size' => 'small', // null, 'large', 'small' or 'mini'
		'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
		'htmlOptions' => ['class' => 'filter-btn'],
		'buttons' => array(
			array('label' => 'BACK', 'icon' => 'chevron-left', 'url' => array('plants/savingsL2', 'filter' => $model->divisionname)),
			array('label' => 'Details', 'url' => array('plants/savingsL3Details','filter' => $model->id)),
		),
	));?>
</div>

<h1>Saving Projects <small><?php echo $model->name.", ".$model->divisionname;?> (L3)</small></h1>

<?php
	// let the service function in model Projects do all computation and massive assign 
	// the resulting variables into the local namespace
	extract(Projects::computeSavings($dataProvider));
?>

<?php $this->renderPartial('_savingsLwidget', array(
	'scope_title' => $model->name,
	'scope_subtitle' => 'Plant',
	'project_cnt' => $project_cnt,
	'validated_savings' => $validated_savings,
	'plan' => $plan,
	'realize' => $realize,
	'total_saving' => $potential_by_year,
	'year' => '2020-'.Pmp::currentYear, // note that year is used as a string lable (not a number)
	'saving_target' => $saving_target,
));?>

<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'projects-grid',
	'dataProvider' => $dataProvider,
	'type' => 'striped',
	'columns' => array(
        array(
			'name' => 'Name',
			'value' => function($data){ echo CHtml::link($data->name, array("plants/savingsL3", "filter" => $data->id)); },
		),
		'division.name:text:Division',
		array(
			'name' => '#Doi 1',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 1)); }
		),		
		array(
			'name' => 'Doi1',
			'value' => function($data) { echo number_format($data->getTargetDoi1(),2); }
		),
		array(
			'name' => '#Doi 2',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 2)); }
		),		
		array(
			'name' => 'Doi2',
			'value' => function($data) { echo number_format($data->getTargetDoi2(),2); }
		),
		array(
			'name' => '#Doi 3',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 3)); }
		),		
		array(
			'name' => 'Doi3',
			'value' => function($data) { echo number_format($data->getTargetDoi3(),2); }
		),
		array(
			'name' => '#Doi 4',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 4)); }
		),		
		array(
			'name' => 'Doi4',
			'value' => function($data) { echo number_format($data->getTargetDoi4(),2); }
		),
		array(
			'name' => '#Doi 5',
			'value' => function($data) { echo Projects::model()->CountByAttributes(array('plant_id' => $data->id,'doi' => 5)); }
		),
		array(
			'name' => 'Doi5',
			'value' => function($data) { echo number_format($data->getTargetDoi5(),2); }
		),
		array(
			'name' => 'Saving Target',
			'value' => function($data) use ($saving_target) { echo number_format($saving_target,2); },
		)
	),
)); ?>

<?php
if (count($model->projects)) {
	echo "<h2>Projects in $model->name</h2>";

	// we may want to move the dataProvider to the controller (instead of the view class)
	$dataProv = new CActiveDataProvider('Projects', array(
		'criteria' => array('condition' => 'plant_id='.$model->id),
	));
	$this->widget('bootstrap.widgets.TbGridView', array(
		'id' => 'projects-grid2',
		'dataProvider' => $dataProv,
		'type' => 'striped',
		'columns' => array(
			'id',
			array(
				'name' => 'name',
				'value' => function($data) { echo CHtml::link($data->name, array('projects/view', 'id' => $data->id)); },
			),
			'doi',
			array(
				'name' => 'Cost Reduction',
				'value' => function($data) { echo number_format($data->savingsValue, 2); },
			),			
			'end_date',
			array(
				'name' => 'Approval',
				'value' => function($data) {
					foreach ($data->tags as $tag) {
						if (preg_match('/^DoI2/', $tag->tag)) 
                        	echo " ".Ytk::EncodeSuccess('DoI2');
						if (preg_match('/^DoI5/', $tag->tag))
							echo " ".Ytk::EncodeSuccess('DoI5');
					}
				}
			),		
	)));
}
?>

<?php $this->renderPartial('_savingsLwaterfall', array(
	'doi' => $doi,
	'offset' => $offset,
	'saving_target' => $saving_target,
));?>