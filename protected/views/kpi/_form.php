<?php
/* @var $this KpiController */
/* @var $model Kpi */
/* @var $form CActiveForm */

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
	'id' => 'kpi-form',
	'enableAjaxValidation' => false,
)); ?>

	<p class="help-block">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model, 'shortname'); ?>
			<?php echo $form->textField($model,'shortname', ['class' => 'span12']); ?>
			<?php echo $form->error($model,'shortname'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model, 'name'); ?>
			<?php echo $form->textField($model,'name', ['class' => 'span12']); ?>
			<?php echo $form->error($model,'name'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->textAreaRow($model,'description', ['rows' => 6, 'cols' => 50, 'class' => 'span12']); ?>
			<?php echo $form->error($model,'description'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model, 'category'); ?>
			<?php echo $form->textField($model,'category', ['class' => 'span12']); ?>
			<?php echo $form->error($model,'category'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span10">
			<?php echo Pmp::createTypeahead($form, $model, 'unit', ['class' => 'span12 input-large']); ?>
			<?php echo $form->error($model,'unit'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span10">
			<?php echo Pmp::createTypeahead($form, $model, 'type', ['class' => 'span12 input-large']); ?>
			<?php echo $form->error($model,'type'); ?>
		</div>	
	</div><br/>	

	<div class="form-actions2">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create' : 'Save',
		)); ?>
	</div>

<?php $this->endWidget(); ?>
