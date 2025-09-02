<?php
/* @var $this UsecasesUsecasesController */
/* @var $model UsecasesUsecases */
/* @var $form CActiveForm */

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
	'id' => 'usecases-usecases-form',
	'enableAjaxValidation' => false,
	'type' => 'vertical',
)); ?>

	<p class="help-block">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<div class="span4">
			<?php echo $form->dropDownListRow($model,'src_usecases_id', CHtml::listData(Usecases::model()->findAll(), 'usecases_id','name'), ['class' => 'span4']); ?>
			<?php // echo $form->error($model,'src_usecases_id'); ?>
		</div>	

		<div class="span4">
		<?php echo $form->dropDownListRow($model,'dest_usecases_id', CHtml::listData(Usecases::model()->findAll(), 'usecases_id','name'), ['class' => 'span4']); ?>
			<?php // echo $form->error($model,'dest_usecases_id'); ?>
		</div>	
	</div>	

	<div class="row">
		<div class="span8">
			<?php echo $form->dropDownListRow($model,'relation', ['depends' => 'depends', 'supports' => 'supports'], ['class' => 'span4']); ?>
			<?php // echo $form->error($model,'relation'); ?>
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
