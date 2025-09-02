<?php
/* @var $this UserSettingsController */
/* @var $model UserSettings */
/* @var $form CActiveForm */

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', [
	'id' => 'user-settings-form',
	'enableAjaxValidation' => false,
	'type' => 'vertical',
]); ?>

	<p class="help-block">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<div class="span8">
			<?php echo $form->label($model, 'user_id'); ?>
			<?php echo $form->dropDownList($model, 'user_id', CHtml::listdata(User::model()->findAll(['order' => 'username ASC']), 'id', 'username'), ['class' => 'span5']); ?>
			<?php echo $form->error($model, 'user_id'); ?>
		</div>	
	</div>	

	<div class="row">
		<div class="span8">
			<?php echo $form->label($model, 'category'); ?>
			<?php echo $form->dropDownList($model, 'category', array_combine(UserSettings::getCategories(), UserSettings::getCategories()), ['class' => 'span5', 'disabled' => $model->isNewRecord ? false : true]); ?>
			<?php echo $form->error($model, 'category'); ?>
		</div>	
	</div>	

	<?php if (!$model->isNewRecord): ?>
	<div class="row">
		<div class="span8">
			<?php 
				if ($model->category == "projects") {
					$options = CHtml::listData(Projects::model()->findAll(), 'id', 'name');
					echo $form->checkBoxListInlineRow($model, 'settings', $options);
				} else if ($model->category == "plants") {
					$options = Plants::filterColumn('all', 'name', Plants::plant);
					echo $form->checkBoxListInlineRow($model, 'settings', $options);
				} else {
					echo "Internal Error: Category is invalid";
				}
			?>
			<?php echo $form->error($model, 'settings'); ?>
		</div>	
	</div>	
	<?php endif; ?>

	<div class="">
		<?php $this->widget('bootstrap.widgets.TbButton', [
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create' : 'Save',
		]); ?>
	</div>

<?php $this->endWidget(); ?>
