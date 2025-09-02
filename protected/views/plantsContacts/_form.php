<?php
/* @var $this PlantsContactsController */
/* @var $model PlantsContacts */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'id' => 'plants-contacts-form',
	'enableAjaxValidation' => false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model, 'plant_id'); ?>
			<?php echo $form->dropDownList($model, 'plants_id', CHtml::listdata(Plants::model()->active()->findAll(['order' => 'name ASC']), 'id', 'name'), ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'plant_id'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model, 'email'); ?>
			<?php echo $form->textField($model,'email', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'email'); ?>
		</div>
	</div>
	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model, 'role'); ?>
			<?php echo $form->checkBoxList($model, 'role', PlantsContacts::listRoles()); ?>
			<?php echo $form->error($model, 'role'); ?>
		</div>
	</div>
	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->labelEx($model, 'role_leader'); ?>
			<?php echo $form->checkBox($model,'role_leader'); ?>
			<?php echo $form->error($model, 'role_leader'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create' : 'Save',
		)); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->