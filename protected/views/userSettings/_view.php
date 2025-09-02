<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('user_settings_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->user_settings_id), ['view', 'id' => $data->user_settings_id]); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('user_id')); ?>:</b>
	<?php echo CHtml::encode($data->user->username); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('category')); ?>:</b>
	<?php echo CHtml::encode($data->category); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('settings')); ?>:</b>
	<?php echo CHtml::encode(Yii::app()->format->formatArray($data->settings)); ?>
	<br />

</div>