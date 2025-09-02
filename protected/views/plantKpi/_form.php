<?php
/* @var $this PlantKpiController */
/* @var $model PlantKpi */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm', array(
	'id' => 'plant-kpi-form',
	// Please note: When you enable ajax validation, make sure the corresponding
	// controller action is handling ajax validation correctly.
	// There is a call to performAjaxValidation() commented in generated controller code.
	// See class documentation of CActiveForm for details on this.
	'enableAjaxValidation' => false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model,'plants_id'); ?>
			<?php echo $form->textField($model,'plants_id', ['class' => 'span12']); ?>
			<?php echo $form->error($model,'plants_id'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model,'kpi_id'); ?>
			<?php echo $form->textField($model,'kpi_id', ['class' => 'span12']); ?>
			<?php echo $form->error($model,'kpi_id'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model,'year'); ?>
			<?php echo $form->textField($model,'year', ['class' => 'span12']); ?>
			<?php echo $form->error($model,'year'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model,'month'); ?>
			<?php echo $form->textField($model,'month', ['class' => 'span12']); ?>
			<?php echo $form->error($model,'month'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model,'value'); ?>
			<?php echo $form->textField($model,'value', ['class' => 'span12']); ?>
			<?php echo $form->error($model,'value'); ?>
		</div>
	</div>

	<div class="row-fluid buttons">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create' : 'Save',
		)); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->