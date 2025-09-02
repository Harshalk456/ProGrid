<?php $this->pageTitle = Yii::app()->name; 
$model = Plants::model()->findByPk($id);
?>

<?php
$dp_projects = new CActiveDataProvider('Projects', [
	'criteria' => [
		'condition' => "plant_id=$model->id AND doi IN (1,2,3,4)",
		'order' => 'end_date DESC',
	],
	'pagination' => ['pageSize' => 10]
]);
// compute the savings of that current plant
$projects = Projects::model()->findAll("doi>=4 AND plant_id=$model->id AND start_date>=\"2023-01-01\"");
$saving = 0;
foreach ($projects as $p) {
    $saving += $p->cost_actual;
}
?>

<h2>Ongoing Project in <?php echo $model->name;?></h2>
<div class="homepage_background_banner">
    <div class="home-content">

        <div class="row contents-lists">

            <div class="span2 contents-topic">
                <h2><?php echo number_format(Projects::model()->count(['with' => 'plant', 'condition' => 'end_date<="2024-12-31" AND end_date>="2024-01-01" AND plant.active=1 AND plant.id='.$id]), 0); ?></h2>
                <p>Ongoing Projects<br></p>
                <!-- <p><?php echo CHtml::link('Details', ['/plants/savingsLx'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p> -->
            </div>

            <div class="span2 contents-topic">
                <h2><?php
                    echo number_format($saving/ 1e3, 2); ?> t€
                </h2>
                <p>Savings Productivity<br>(live)</p>
                <!-- <p><?php echo CHtml::link('Details', ['/plants/savingsLx'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p> -->
            </div>
        </div>

    </div>
</div>
<div class="overflow">
<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'projects-grid',
	'dataProvider' => $dp_projects,
	'type' => 'striped',
	'template' => Ytk::paginationTemplate(),
	'columns' => array(
		array(
			'name' => 'Name',
			'value' => function($data) { 
				echo CHtml::link($data->name, array("projects/view","id" => $data->id)).' '; 
				echo CHtml::link('<i class="icon-pencil"></i>', array("projects/update","id" => $data->id)); 
			},
		),
		'projectsTypes.letterCode:text:Type',
		'doi',
		array(
			'name' => 'Status',
			'value' => function($data) { echo ProjectsMilestones::getStatusMarkup($data->status); },
		),
        'cost_target',
		'start_date',
		array(
			'name' => 'End Date',
			'header' => CHtml::link('End Date', ['projects/analyze', 'Projects_sort' => 'end_date', 'filter' => $_GET['filter'] ?? '']),
			'value' => function($data) {
				if ($data->doi >= 4)
					echo Ytk::EncodeInfo($data->end_date);
				else if (strtotime($data->end_date) > time() && $data->doi < 4)
					echo Ytk::EncodeSuccess($data->end_date);
				else
					echo Ytk::EncodeImportant($data->end_date);
			}
		),
		array(
			'name' => 'Report Date',
			'header' => CHtml::link('Report Date', array('projects/analyze', 'Projects_sort' => 'changed_date', 'filter' => $_GET['filter'] ?? '')),
			'value' => function($data) {
				if ($data->doi >=5)
					echo Ytk::EncodeInfo($data->change_date);
				else if (strtotime($data->change_date) < time() - 5184000 )	// 60 days
					echo Ytk::EncodeImportant($data->change_date);
				else if (strtotime($data->change_date) < time() - 2592000)	// 30 days
					echo Ytk::EncodeWarning($data->change_date);
				else
					echo Ytk::EncodeSuccess($data->change_date);
			}
		),		
	),
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
	],
)); ?>
</div>

