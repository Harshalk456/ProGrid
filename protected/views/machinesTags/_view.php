<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('machines_tags_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->machines_tags_id),array('view','id' => $data->machines_tags_id)); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('machines_id')); ?>:</b>
	<?php echo CHtml::encode($data->machines_id); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('key')); ?>:</b>
	<?php echo CHtml::encode($data->key); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('value')); ?>:</b>
	<?php echo CHtml::encode($data->value); ?>
	<br />

</div>