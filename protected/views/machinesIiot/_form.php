<?php
/* @var $this MachinesIiotController */
/* @var $model MachinesIiot */
/* @var $form CActiveForm */

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', [
	'id' => 'machines-iiot-form',
	'enableAjaxValidation' => false,
	'type' => 'vertical',
]); ?>

	<p class="help-block">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'machines_id'); ?>
            <?php echo $form->dropDownList($model, 'machines_id',
                CHtml::listdata(Machines::model()->findAll(), 'machine_id', 'machine_name'),
                ['class' => 'span12 input-large']
            ); ?>
			<?php echo $form->error($model, 'machines_id'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
		<?php echo $form->labelEx($model, 'iiotDeviceId'); ?>

			<?php echo $form->textField($model, 'iiotDeviceId', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'iiotDeviceId'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
		<?php echo $form->labelEx($model, 'displayName'); ?>

			<?php echo $form->textField($model, 'displayName', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'displayName'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'department'); ?>
			<?php echo $form->textField($model, 'department', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'department'); ?>
		</div>	

		<div class="span6">
			<?php echo $form->labelEx($model, 'building'); ?>
			<?php echo $form->textField($model, 'building', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'building'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
			<?php echo Pmp::createTypeahead($form, $model, 'iiotConnectivityType', ['class' => 'span12 input-large']); ?>
			<?php echo $form->error($model, 'iiotConnectivityType'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'iiotTopic'); ?>
			<?php echo $form->dropDownList($model, 'iiotTopic',
                array_combine(MachinesIiot::getTopicTypes(), MachinesIiot::getTopicTypes()),
                ['class' => 'span12 input-large']
            ); ?>
			<?php echo $form->error($model, 'iiotTopic'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'iiotMAC'); ?>
			<?php echo $form->textField($model, 'iiotMAC', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'iiotMAC'); ?>
		</div>	

		<div class="span6">
			<?php echo $form->labelEx($model, 'iiotIp'); ?>
			<?php echo $form->textField($model, 'iiotIp', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'iiotIp'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'iiotVlan'); ?>
			<?php echo $form->textField($model, 'iiotVlan', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'iiotVlan'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'iiotVirtualDevice'); ?>
			<?php echo $form->checkBox($model, 'iiotVirtualDevice', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'iiotVirtualDevice'); ?>
		</div>	
		
		<div class="span6">
			<?php echo $form->labelEx($model, 'iiotIsConnected'); ?>
			<?php echo $form->checkBox($model, 'iiotIsConnected', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'iiotIsConnected'); ?>
		</div>	
	</div>	

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'iiotIsAvailable'); ?>
			<?php echo $form->checkBox($model, 'iiotIsAvailable', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'iiotIsAvailable'); ?>
		</div>	

		<div class="span6">
			<?php echo $form->labelEx($model, 'iiotIsIpReserved'); ?>
			<?php echo $form->checkBox($model, 'iiotIsIpReserved', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'iiotIsIpReserved'); ?>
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
