<?php
/* @var $this ProjectsKpiController */
/* @var $model ProjectsKpi */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'projects-kpi-form',
    // Please note: When you enable ajax validation, make sure the corresponding
    // controller action is handling ajax validation correctly.
    // There is a call to performAjaxValidation() commented in generated controller code.
    // See class documentation of CActiveForm for details on this.
    'enableAjaxValidation' => false,
));?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php if (UserIdentity::hasRole(['admin'])): ?>
			<?php echo $form->labelEx($model, 'projects_id'); ?>
			<?php echo $form->dropDownList($model, 'projects_id', CHtml::listdata(Projects::model()->findAll(), 'id', 'name'), ['class' => 'span5']); ?>
			<?php echo $form->error($model, 'projects_id'); ?>
		<?php else: ?>
			<?php echo $form->labelEx($model, 'projects_id'); ?>
			<?php echo $form->hiddenField($model, 'projects_id'); ?>
			<?php echo CHtml::textField('', Projects::model()->findByPk($model->projects_id)->name ?? "N/A", ['class' => 'span5', 'disabled' => true]); ?>
		<?php endif; ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'kpi'); ?>
		<?php echo $form->dropDownList($model, 'kpi', array_combine(ProjectsKpi::getKpis(), ProjectsKpi::getKpis()), ['class' => 'span5']); ?>
		<?php echo $form->error($model, 'kpi'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'initial'); ?>
		<?php echo $form->textField($model, 'initial', ['class' => 'span5']); ?>
		<?php echo $form->error($model, 'initial'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'target'); ?>
		<?php echo $form->textField($model, 'target', ['class' => 'span5']); ?>
		<?php echo $form->error($model, 'target'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'achieved'); ?>
		<?php echo $form->textField($model, 'achieved', ['class' => 'span5']); ?>
		<?php echo $form->error($model, 'achieved'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'updated'); ?>
		<?php echo $form->textField($model, 'updated', ['placeholder' => 'YYYY-MM-DD']); ?>
		<?php echo $form->error($model, 'updated'); ?>
	</div>

	<div class="row">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create & back' : 'Save & back',
		));?>

		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create & New' : 'Save & New',
			// this adds the parameter-value pair ('workflow': 'new') to the form data transported in _POST to the action in the controller
			'htmlOptions' => array(
				'name' => 'workflow',
				'value' => 'create',
			),
		));?>

		<?php
		$this->widget('bootstrap.widgets.TbButton', array(
			'type' => 'primary',
			'label' => 'back to Project',
			'icon' => 'chevron-left',
			'url' => array('Projects/view', 'id' => $model->projects_id),
		));
		?>
	</div>

<?php $this->endWidget();?>

</div><!-- form -->