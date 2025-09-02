<?php
/* @var $this UsecasesController */
/* @var $model Usecases */
/* @var $form CActiveForm */

Yii::app()->ytk->register('simplemde');

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'usecases-form',
    'enableAjaxValidation' => false,
    'type' => 'vertical',
));?>

<p class="help-block">Fields with <span class="required">*</span> are required.</p>

<?php echo $form->errorSummary($model); ?>

<div class="row-fluid">
	<div class="span10">
		<?php echo $form->textFieldRow($model, 'name', ['class' => 'span12']); ?>
		<?php echo $form->error($model, 'name'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span10">
		<?php echo $form->textAreaRow($model, 'description', ['class' => 'span12']); ?>
		<?php echo $form->error($model, 'description'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span10">
		<?php 
			$options = array_combine(Usecases::getDepartments(), Usecases::getDepartments());
			echo $form->checkBoxListInlineRow($model, 'department', $options);
		?>
		<?php echo $form->error($model, 'department'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span10">
		<?php echo $form->textAreaRow($model, 'tags', ['class' => 'span12']); ?>
		<?php echo $form->error($model, 'tags'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span10">
		<?php echo $form->textFieldRow($model, 'data_url', ['class' => 'span12']); ?>
		<?php echo $form->error($model, 'data_url'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span10">
		<?php echo Pmp::createTypeahead($form, $model, 'related_program'); ?>
		<?php echo $form->error($model, 'related_program'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span10">
		<?php echo $form->dropDownListRow($model, 'digi_stage', Usecases::getMaturityLevel(), ['class' => 'span12']); ?>
		<?php echo $form->error($model, 'digi_stage'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span10">
		<?php echo $form->textAreaRow($model, 'business_value', ['class' => 'span12']); ?>
		<?php echo $form->error($model, 'business_value'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span10">
		<?php echo $form->textAreaRow($model, 'business_effort', ['class' => 'span12']); ?>
		<?php echo $form->error($model, 'business_effort'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span3">
		<?php echo $form->dropDownListRow($model, 'production_cost', Usecases::getKpiImpactLevel()); ?>
		<?php echo $form->error($model, 'production_cost'); ?>
	</div>
	<div class="span3">
		<?php echo $form->dropDownListRow($model, 'time', Usecases::getKpiImpactLevel()); ?>
		<?php echo $form->error($model, 'time'); ?>
	</div>
	<div class="span3">
		<?php echo $form->dropDownListRow($model, 'quality', Usecases::getKpiImpactLevel()); ?>
		<?php echo $form->error($model, 'quality'); ?>
	</div>
</div>
<div class="row-fluid">
	<div class="span3">
		<?php echo $form->dropDownListRow($model, 'flexibility', Usecases::getKpiImpactLevel()); ?>
		<?php echo $form->error($model, 'flexibility'); ?>
	</div>
	<div class="span3">
		<?php echo $form->dropDownListRow($model, 'sustainability', Usecases::getKpiImpactLevel()); ?>
		<?php echo $form->error($model, 'sustainability'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span10">
		<?php 
			$options = array_combine(Usecases::getScopes(), Usecases::getScopes());
			echo $form->checkBoxListInlineRow($model, 'scope', $options);
		?>
		<?php echo $form->error($model, 'scope'); ?>
	</div>
</div>

<div class="row-fluid">
	<div class="span10">
		<?php echo $form->textFieldRow($model, 'total_potential', ['class' => 'span12']); ?>
		<?php echo $form->error($model, 'total_potential'); ?>
	</div>
</div><br/>

<script>
	var settings = <?php echo Pmp::createMdeTemplate(); ?>;
	settings.element = document.getElementById("Usecases_description"); 
	var note_mde = new EasyMDE(settings);
	// edit the hights of the markdown edit field
	function resizeEdit(newsize)
	{ $(".CodeMirror").css("height", newsize); }
</script>

<div class="row-fluid">
	<div class="span4">
	<?php $this->widget('bootstrap.widgets.TbButton', array(
		'buttonType' => 'submit',
		'type' => 'primary',
		'label' => $model->isNewRecord ? 'Create' : 'Save',
		));?>
	</div>
</div>

<?php $this->endWidget();?>
