<?php
/* @var $this EnablersController */
/* @var $model Enablers */
/* @var $form CActiveForm */

Yii::app()->ytk->register('simplemde');

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
	'id' => 'enablers-form',
	'enableAjaxValidation' => false,
	'type' => 'vertical',
)); ?>

	<p class="help-block">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->textFieldRow($model,'name', ['class' => 'span12']); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->textAreaRow($model,'description', ['class' => 'span12']); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->textFieldRow($model,'data_url', ['class' => 'span12']); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->textFieldRow($model,'category', ['class' => 'span12']); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->textFieldRow($model,'process_owner', ['class' => 'span12']); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span10">
			<?php echo $form->textFieldRow($model,'progress', ['class' => 'span12']); ?>
		</div>	
	</div><br/>	
	<script>
		var settings = <?php echo Pmp::createMdeTemplate(); ?>;
		settings.element = document.getElementById("Enablers_description"); 
		var note_mde = new EasyMDE(settings);
		// edit the hights of the markdown edit field
		function resizeEdit(newsize)
		{ $(".CodeMirror").css("height", newsize); }
	</script>

	<div class="row-fluid">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create' : 'Save',
		)); ?>
	</div>

<?php $this->endWidget(); ?>
