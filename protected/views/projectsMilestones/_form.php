<?php
/* @var $this ProjectsMilestonesController */
/* @var $model ProjectsMilestones */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'projects-milestones-form',
    // Please note: When you enable ajax validation, make sure the corresponding
    // controller action is handling ajax validation correctly.
    // There is a call to performAjaxValidation() commented in generated controller code.
    // See class documentation of CActiveForm for details on this.
    'enableAjaxValidation' => false,
));?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'project_id'); ?>
		<?php echo $form->dropDownList($model, 'project_id', CHtml::listdata(Projects::model()->findAll(), 'id', 'name'), ['class' => 'span5']); ?>
		<?php echo $form->error($model, 'project_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'milestone_no'); ?>
		<?php echo $form->textField($model, 'milestone_no', ['class' => 'span5']); ?>
		<?php echo $form->error($model, 'milestone_no'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'deliverables'); ?>
		<?php echo $form->textArea($model, 'deliverables', ['rows' => 3, 'cols' => 50, 'class' => 'span5']); ?>
		<?php echo $form->error($model, 'deliverables'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'target'); ?>
		<?php echo $form->textField($model, 'target', ['placeholder' => 'YYYY-MM-DD']); ?>
		<?php echo $form->error($model, 'target'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'expected'); ?>
		<?php echo $form->textField($model, 'expected', ['placeholder' => 'YYYY-MM-DD']); ?>
		<?php if ($model->isNewRecord): ?>
			<span class="small help-block">If you leave this field blank, it will be automatically filled with "Target date" value.</span>
		<?php endif;?>
		<?php echo $form->error($model, 'expected'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'status'); ?>
		<?php echo $form->dropDownList($model, 'status', array(
    '1' => 'on track (green)',
    '2' => 'behind schedule (yellow)',
    '3' => 'action needed (red)',
), ['class' => 'span5']); ?>
		<?php echo $form->error($model, 'status'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'changed'); ?>
		<?php echo $form->textField($model, 'changed', ['placeholder' => 'YYYY-MM-DD']); ?>
		<?php echo $form->error($model, 'changed'); ?>
	</div>

	<div class="row">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
    'buttonType' => 'submit',
    'type' => 'primary',
    'label' => $model->isNewRecord ? 'Create & Back' : 'Save & Back',
));?>

		<?php $this->widget('bootstrap.widgets.TbButton', array(
    'buttonType' => 'submit',
    'type' => 'primary',
    'label' => $model->isNewRecord ? 'Create & New' : 'Save & New',
    'htmlOptions' => ['name' => 'workflow', 'value' => 'create'], // this adds the parameter-value pair ('workfow': 'create') to the form data transported in _POST to the action in the controller
));?>

		<?php
$this->widget('bootstrap.widgets.TbButton', array(
    'type' => 'primary',
    'label' => 'back to Project',
    'icon' => 'chevron-left',
    'url' => array('Projects/view', 'id' => $model->project_id),
));
?>
	</div>

<?php $this->endWidget();?>

</div><!-- form -->