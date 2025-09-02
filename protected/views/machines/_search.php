<?php
/* @var $this MachinesController */
/* @var $model Machines */
/* @var $form CActiveForm */
?>

<div class="wide form">

	<?php $form = $this->beginWidget('CActiveForm', array(
		'action' => Yii::app()->createUrl($this->route),
		'method' => 'get',
	)); ?>

	<div class="row">
		<?php echo $form->label($model, 'machine_id'); ?>
		<?php echo $form->textField($model, 'machine_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'plant_id'); ?>
		<?php echo $form->textField($model, 'plant_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'production_technology_id'); ?>
		<?php echo $form->textField($model, 'production_technology_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'machine_name'); ?>
		<?php echo $form->textArea($model, 'machine_name', array('rows' => 6, 'cols' => 50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'fabrication_year'); ?>
		<?php echo $form->textField($model, 'fabrication_year'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'control_type'); ?>
		<?php echo $form->textArea($model, 'control_type', array('rows' => 6, 'cols' => 50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'windows_version'); ?>
		<?php echo $form->textArea($model, 'windows_version', array('rows' => 6, 'cols' => 50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'is_dnc_connected'); ?>
		<?php echo $form->textField($model, 'is_dnc_connected'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'remaining_depreciation_time'); ?>
		<?php echo $form->textField($model, 'remaining_depreciation_time'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'remaining_booked_value'); ?>
		<?php echo $form->textField($model, 'remaining_booked_value'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'original_capex'); ?>
		<?php echo $form->textArea($model, 'original_capex', array('rows' => 6, 'cols' => 50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'width'); ?>
		<?php echo $form->textArea($model, 'width', array('rows' => 6, 'cols' => 50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'length'); ?>
		<?php echo $form->textArea($model, 'length', array('rows' => 6, 'cols' => 50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'yearly_workorders'); ?>
		<?php echo $form->textField($model, 'yearly_workorders'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'batch_size_range'); ?>
		<?php echo $form->textArea($model, 'batch_size_range', array('rows' => 6, 'cols' => 50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'average_batch_size'); ?>
		<?php echo $form->textField($model, 'average_batch_size'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'shifts_number'); ?>
		<?php echo $form->textField($model, 'shifts_number'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'operators_per_shift'); ?>
		<?php echo $form->textField($model, 'operators_per_shift', array('size' => 10, 'maxlength' => 10)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'hours_per_shift'); ?>
		<?php echo $form->textField($model, 'hours_per_shift', array('size' => 10, 'maxlength' => 10)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'yearly_working_days'); ?>
		<?php echo $form->textField($model, 'yearly_working_days'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'avg_yearly_maintenance_cost'); ?>
		<?php echo $form->textField($model, 'avg_yearly_maintenance_cost'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'created_at'); ?>
		<?php echo $form->textField($model, 'created_at'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model, 'updated_at'); ?>
		<?php echo $form->textField($model, 'updated_at'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Search'); ?>
	</div>

	<?php $this->endWidget(); ?>

</div><!-- search-form -->