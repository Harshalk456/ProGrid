<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
    'Projects' => ['index'],
    'Search'
);

$this->getMenu();
?>

<div class="row">
	<div class="span3">
		<h1><?php echo Pmp::getModelIconImg($this); ?> Projects</h1>
	</div>
	<div class="pull-right">
		<div class="form"> <!-- Search field -->
			<?php
				$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
					'id' => 'projects-form',
					'enableAjaxValidation' => false,
					'action' => Yii::app()->createUrl('projects/search'), // <-- this is a custom action, as implemtnation creating shall be handled by ImplementationController
					'htmlOptions' => ['class' => 'form-inline'],
				));
			?>
			<input name="projects" id="projects" type="text" class="span4" 
				data-provide="typeahead" data-items="8" autocomplete="off"
				data-source="" ></input>
			<?php $this->widget('bootstrap.widgets.TbButton', array(
				'buttonType' => 'submit',
				'label' => 'search',
				'htmlOptions' => ['class' => 'btn btn-progrid-search'],
			));?>
			<?php $this->endWidget(); ?>
		</div><!-- form -->
	</div>
</div> 

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	], 	
	'itemView' => '_view',
)); ?>
