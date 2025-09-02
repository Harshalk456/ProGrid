<?php
/* @var $this PlantsController */
/* @var $model Plants */
/* @var $form CActiveForm */
?>

<div class="form">

	<?php $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
		'id' => 'plants-form',
		// Please note: When you enable ajax validation, make sure the corresponding
		// controller action is handling ajax validation correctly.
		// There is a call to performAjaxValidation() commented in generated controller code.
		// See class documentation of CActiveForm for details on this.
		'enableAjaxValidation' => false,
	)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'name'); ?>
			<?php echo $form->textField($model, 'name', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'name'); ?>
		</div>

		<div class="span6">
			<?php echo $form->labelEx($model, 'longname'); ?>
			<?php echo $form->textField($model, 'longname', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'longname'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'orga_level_id'); ?>
			<?php echo $form->dropDownList($model, 'orga_level_id', CHtml::listdata(OrgaLevels::model()->findAll(), 'orga_levels_id', 'name'), ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'orga_level_id'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'parent_plants_id'); ?>
			<?php echo $form->dropDownList($model, 'parent_plants_id', CHtml::listdata(Plants::model()->active()->findAll(['order' => 'name ASC']), 'id', 'name'), ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'parent_plants_id'); ?>
		</div>

		<div class="span6">
			<?php echo Pmp::createTypeahead($form, $model, 'region', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'region'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'city'); ?>
			<?php echo $form->textField($model, 'city', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'city'); ?>
		</div>

		<div class="span6">
			<?php echo Pmp::createTypeahead($form, $model, 'country', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'country'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'country_code'); ?>
			<?php echo $form->textField($model, 'country_code', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'country_code'); ?>
		</div>

		<div class="span6">
			<?php echo $form->labelEx($model, 'local_currency'); ?>
			<?php echo $form->dropDownList($model, 'local_currency', array_combine(Plants::getCurrencies(), Plants::getCurrencies()), ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'local_currency'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'latitude'); ?>
			<?php echo $form->textField($model, 'latitude', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'latitude'); ?>
		</div>

		<div class="span6">
			<?php echo $form->labelEx($model, 'longitude'); ?>
			<?php echo $form->textField($model, 'longitude', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'longitude'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($model, 'order_type'); ?>
			<?php echo $form->dropDownList($model, 'order_type', array_combine(Plants::getOrderTypes(), Plants::getOrderTypes()), ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'order_type'); ?>
		</div>

		<div class="span4">
			<?php echo $form->labelEx($model, 'cost_level'); ?>
			<?php echo $form->dropDownList($model, 'cost_level', array_combine(Plants::getCostLevelTypes(), Plants::getCostLevelTypes()), ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'cost_level'); ?>
		</div>

		<div class="span4">
			<?php echo $form->labelEx($model, 'purpose'); ?>
			<?php echo $form->dropDownList($model, 'purpose', ['SPS' => 'SPS', 'MPS' => 'MPS'], ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'purpose'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'ru'); ?>
			<?php echo $form->textField($model, 'ru', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'ru'); ?>
		</div>

		<div class="span6">
			<?php echo $form->labelEx($model, 'L2ID'); ?>
			<?php echo $form->textField($model, 'L2ID', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'L2ID'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'active'); ?>
			<?php echo $form->dropDownList($model, 'active', ['1' => 'Yes', '0' => 'No'], ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'active'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'valid_from'); ?>
			<?php echo $form->textField($model, 'valid_from', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'valid_from'); ?>
		</div>

		<div class="span6">
			<?php echo $form->labelEx($model, 'valid_until'); ?>
			<?php echo $form->textField($model, 'valid_until', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'valid_until'); ?>
		</div>
	</div><br />

	<div class="row-fluid">
		<div class="span4">
			<?php
			// If the user is temporary, create a new button which redirects them to the create action after submit
			if (UserIdentity::hasRole("temporary")) {
				$this->widget('bootstrap.widgets.TbButton', array(
					'buttonType' => 'submit',
					'type' => 'primary',
					'label' => 'Create & New',
					// this adds the parameter-value pair ('workflow': 'new') to the form data transported in _POST
					'htmlOptions' => array(
						'name' => 'workflow',
						'value' => 'create',
					),
				));
			} else {
				$this->widget('bootstrap.widgets.TbButton', array(
					'buttonType' => 'submit',
					'type' => 'primary',
					'label' => $model->isNewRecord ? 'Create' : 'Save',
				));
			} ?>
		</div>
	</div>

	<?php $this->endWidget(); ?>

</div><!-- form -->