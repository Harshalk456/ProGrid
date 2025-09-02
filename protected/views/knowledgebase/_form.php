<?php
/* @var $this KnowledgebaseController */
/* @var $model Knowledgebase */
/* @var $form CActiveForm */

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', [
	'id' => 'knowledgebase-form',
	'enableAjaxValidation' => false,
	'type' => 'vertical',
]); ?>

	<p class="help-block">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<div class="span8">
			<?php echo $form->textAreaRow($model, 'model', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>
			<?php echo $form->error($model, 'model'); ?>
		</div>	
	</div>	

	<div class="row">
		<div class="span8">
			<?php echo $form->textFieldRow($model, 'src_id', array('class' => 'span5')); ?>
			<?php echo $form->error($model, 'src_id'); ?>
		</div>	
	</div>	

	<div class="row">
		<div class="span8">
			<?php echo $form->textAreaRow($model, 'embedding_model', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>
			<?php echo $form->error($model, 'embedding_model'); ?>
		</div>	
	</div>	

	<div class="row">
		<div class="span8">
			<?php echo $form->textFieldRow($model, 'updated_at', array('class' => 'span5')); ?>
			<?php echo $form->error($model, 'updated_at'); ?>
		</div>	
	</div>	

	<div class="row">
		<div class="span8">
			<?php echo $form->textAreaRow($model, 'embedding', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>
			<?php echo $form->error($model, 'embedding'); ?>
		</div>	
	</div>	

	<div class="">
		<?php $this->widget('bootstrap.widgets.TbButton', [
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create' : 'Save',
		]); ?>
	</div>

<?php $this->endWidget(); ?>
