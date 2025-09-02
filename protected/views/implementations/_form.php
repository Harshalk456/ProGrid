<?php
/* @var $this ImplementationsController */
/* @var $model Implementations */
/* @var $planning_mode bool */
/* @var $form CActiveForm */

Yii::app()->ytk->register('simplemde');

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'implementations-form',
    'enableAjaxValidation' => false,
    'type' => 'vertical',
)); ?>
	<p class="help-block">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row-fluid">
		<div class="span8">
			<?php echo $form->textFieldRow($model, 'name', ['class' => 'span12']); ?>
		</div>	

		<div class="span4">
			<?php echo $form->dropDownListRow($model, 'plants_id', CHtml::listdata(Plants::model()->active()->findAll(['order' => 'name ASC']), 'id', 'name'), ['class' => 'span12']); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->textAreaRow($model, 'description', ['class' => 'span12']); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
			<?php if (!$planning_mode) echo $form->textFieldRow($model, 'data_url', ['class' => 'span12']); ?>
		</div>	
	</div>	

<?php // **START** we remove the following fields from the editor as there fields are reprecated and subject to removal in future versions 
	if (false): ?>
	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->textFieldRow($model, 'department', ['class' => 'span12']); ?>
		</div>	
	</div>	
<?php // **END**  end of removel block
	endif; ?>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->textFieldRow($model, 'start_date', ['class' => 'span12']); ?>
		</div>	

		<div class="span6">
			<?php echo $form->textFieldRow($model, 'end_date', ['class' => 'span12']); ?>
		</div>	
	</div>	

<?php // **START** we remove the following fields from the editor as there fields are reprecated and subject to removal in future versions 
	if (false): ?>
	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->textFieldRow($model, 'effort_capacity', ['class' => 'span12']); ?>
		</div>	

		<div class="span4">
			<?php echo $form->textFieldRow($model, 'effort_invest', ['class' => 'span12']); ?>
		</div>	

		<div class="span4">
			<?php echo $form->textFieldRow($model, 'effort_annual', ['class' => 'span12']); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span6">
			<?php  if (!$planning_mode) echo $form->textFieldRow($model, 'savings_once', ['class' => 'span12']); ?>
		</div>	

		<div class="span6">
			<?php if (!$planning_mode) echo $form->textFieldRow($model, 'savings_annual', ['class' => 'span12']); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->textFieldRow($model, 'savings_kpi', ['class' => 'span12']); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
			<?php if (!$planning_mode) echo $form->textFieldRow($model, 'provider', ['class' => 'span12']); ?>
		</div>	
	</div>	

<?php // **END**  end of removel block
	endif; ?>

	<div class="row-fluid">
		<div class="span12">
			<?php if ($planning_mode) $model->doi = 1; 
				// echo $form->textFieldRow($model, 'doi', ['class' => 'span12']); 
				?>
				<?php echo $form->labelEx($model, 'doi'); ?>
				<?php echo $form->dropDownList($model, 'doi', array(
						'0' => '0: no state | usecases not required in plant',
						'1' => '1: Actions identified',
						'2' => '2: Potentials verified',
						'3' => '3: Measures initiated',
						'4' => '4: Implementation completed',
						'5' => '5: Full P&L Effect',
					), ['class' => 'span12']); ?>
				<?php echo $form->error($model, 'doi'); ?>

		</div>	
	</div><br/>	

	<script>
		var settings = <?php echo Pmp::createMdeTemplate(); ?>;
		settings.element = document.getElementById("Implementations_description"); 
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
