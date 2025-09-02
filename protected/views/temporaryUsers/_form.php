<div class="form">
	<?php $form = $this->beginWidget('CActiveForm', array(
    'id' => 'temporary_users-_form-form',
    'enableAjaxValidation' => false,
));?>

	<?php echo $form->errorSummary($model); ?>
	<div class="row">
		<?php echo $form->labelEx($model, 'settings'); ?>
		<span class="small help-block"> Select the functionality you want to give the temporary user access to.</span>
		<?php echo $form->dropDownList(
			$model,
			'settings',
			array(
				'machines' => 'Machines',
				'products' => 'Products',
			)
		); ?>
		<?php echo $form->error($model, 'settings'); ?>
	</div>
	<br/>
	
	<div class="row">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => 'Create Link',
		));?>
	</div>

	<?php $this->endWidget();?>

</div><!-- form -->