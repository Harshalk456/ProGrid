<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm', array(
	'action' => Yii::app()->createUrl($this->route),
	'method' => 'get',
)); ?>

	<?php echo $form->textFieldRow($model, 'machines_iiot_id', array('class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'machines_id', array('class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'department', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'building', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'iiotDeviceId', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'displayName', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'iiotConnectivityType', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'iiotTopic', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'iiotVirtualDevice', array('class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'iiotMAC', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'iiotIp', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'iiotVlan', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'iiotIsConnected', array('class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'iiotIsAvailable', array('class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'iiotIsIpReserved', array('class' => 'span8')); ?>

	<div class="form-actions">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => 'Search',
		)); ?>
	</div>

<?php $this->endWidget(); ?>
