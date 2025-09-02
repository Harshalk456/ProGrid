<?php
/* @var $this UserController */
/* @var $model User */

$this->breadcrumbs = array(
	'Users' => ['index'],
	'Manage',
);

$this->getMenu();

echo "<b>My Roles</b>: ".implode(", ", Yii::app()->user->role); 

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$('#user-grid').yiiGridView('update', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Manage Users</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search','#', ['class' => 'btn btn-progrid-primary']); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search', array(
	'model' => $model,
)); ?>
</div><!-- search-form -->

<?php $this->widget('bootstrap.widgets.TbGridView', array(
	'id' => 'user-grid',
	'dataProvider' => $model->search(),
	'type' => 'striped',
	'template' => Ytk::paginationTemplate(),
	'filter' => $model,
	'pager' => array(	// customize the pager control
		'class' => 'bootstrap.widgets.TbPager',	// when customizing, we must specify the bookstrap class
		'htmlOptions' => ['class' => 'pagination-progrid'], //added customized class to play with the style
		'displayFirstAndLast' => true,			// add the button to jump to first and lage page
	),		
	'columns' => array(
		'id',
		'username',
		'longname',
		'email',
		'role:array',
		'settings',
		array(
			'name' => 'Invite',
			'filter' => '',
			'value' => function($data) 
			{
				echo UserHelper::createInviteLink($data);
			},
		),
		array(
			'class' => 'bootstrap.widgets.TbButtonColumn',
		),
	),
)); ?>
