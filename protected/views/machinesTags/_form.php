<?php
/* @var $this MachinesTagsController */
/* @var $model MachinesTags */
/* @var $form CActiveForm */

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
	'id' => 'machines-tags-form',
	'enableAjaxValidation' => false,
	'type' => 'vertical',
)); ?>

	<p class="help-block">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<div class="span8">
			<?php echo $form->label($model, 'machines_id'); ?>
			<?php echo $form->dropDownList($model, 'machines_id', CHtml::listdata(Machines::model()->findAll(), 'machine_id', 'machine_name'), ['class' => 'span5']); ?>
			<?php echo $form->error($model,'machines_id'); ?>
		</div>	
	</div>	

	<div class="row">
		<div class="span5">
			<?php echo $form->label($model, 'key'); ?>
			<?php echo $form->dropDownList($model, 'key', array_combine(MachinesTags::getTagList(), MachinesTags::getTagList()), array('class' => 'span5')); ?>
			<?php echo $form->error($model, 'key'); ?>
		</div>	
	</div>

	<div class="row">	
		<div class="span5">
			<?php echo $form->label($model, 'value'); ?>
			<?php echo $form->textField($model, 'value', array('rows' => 6, 'cols' => 50, 'class' => 'span5')); ?>
			<?php echo $form->error($model, 'value'); ?>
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
