<?php
/* @var $this PlantsController */
/* @var $model Plants */

$this->breadcrumbs = array(
    'Plants' => ['index'],
    'Manage',
);

$this->getMenu();

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$('#plants-grid').yiiGridView('update', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1><?php echo Pmp::getModelIconImg($this)." Manage Plants"; ?></h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'plants-grid',
    'dataProvider' => $model->search(),
    'type' => 'striped',
    'filter' => $model,
    'columns' => array(
        array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
        ),
        'name',
        'longname',
        'division.name:text:Division',
        'city',
        'country',
        'orga_level.name:text:Type',
    ),
    'pager' => [
        'class' => 'bootstrap.widgets.TbPager',
        'htmlOptions' => ['class' => 'pagination-progrid'],
    ],
));?>
