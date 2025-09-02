<?php
/* @var $this ItToolsController */
/* @var $model ItTools */
/* @var $form CActiveForm */

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
	'id' => 'it-tools-form',
	'enableAjaxValidation' => false,
	'type' => 'vertical',
)); ?>

	<p class="help-block">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'plants_id'); ?>
			<?php 
				$plantList = [];
				$plantList['Plants'] = Plants::filterColumn('all', 'name', [Plants::plant]);
				echo $form->dropDownList($model, 'plants_id', $plantList, ['class' => 'span12']); ?>			
			<?php echo $form->error($model, 'plants_id'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
			<?php echo Pmp::createTypeahead($form, $model, 'name', ['class' => 'span12 input-large']); ?>
			<?php echo $form->error($model, 'name'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'longname'); ?>
			<?php echo $form->textField($model, 'longname', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'longname'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
			<?php echo Pmp::createTypeahead($form, $model, 'category', ['class' => 'span12 input-large']); ?>
			<?php echo $form->error($model, 'category'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'erp_connected'); ?>
			<?php
			$opts = ['1' => "stand alone", 2 => "ERP integrated"];
			echo $form->dropDownList($model, 'erp_connected', $opts, ['class' => 'span12']); ?>
			<?php // echo $form->textFieldRow($model, 'erp_connected', array('class' => 'span12')); ?>
			<?php echo $form->error($model, 'erp_connected'); ?>
		</div>	

		<div class="span6">
			<?php echo $form->textFieldRow($model, 'updated', array('class' => 'span12')); ?>
			<?php echo $form->error($model, 'updated'); ?>
		</div>	
	</div>	

	<div class="">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create' : 'Save',
		)); ?>
	</div>

<?php $this->endWidget(); ?>
