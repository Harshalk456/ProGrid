<?php
/* @var $this ProjectsMilestonesController */
/* @var $model ProjectsMilestones */

$this->breadcrumbs = array(
    'Projects Milestones' => ['index'],
    'Manage',
);

$this->menu = array(
    array('label' => 'List Project Milestones', 'url' => ['index']),
    array('label' => 'Create Project Milestones', 'url' => ['create']),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$('#projects-milestones-grid').yiiGridView('update', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Manage Projects Milestones</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'projects-milestones-grid',
    'dataProvider' => $model->search(),
    'type' => 'striped',
    'filter' => $model,
    'columns' => array(
        array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
        ),
        'project.name',
        'milestone_no',
        'deliverables',
        'target',
        'expected',
        'status',
    ),
));?>
