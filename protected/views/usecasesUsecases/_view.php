<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('usecases_usecases_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->usecases_usecases_id),array('view','id' => $data->usecases_usecases_id)); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('src_usecases_id')); ?>:</b>
	<?php echo CHtml::encode($data->srcUsecases->name); ?>
	<?php echo "(".CHtml::encode($data->src_usecases_id).")"; ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('dest_usecases_id')); ?>:</b>
	<?php echo CHtml::encode($data->destUsecases->name); ?>
	<?php echo "(".CHtml::encode($data->dest_usecases_id).")"; ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('relation')); ?>:</b>
	<?php echo CHtml::encode($data->relation); ?>

</div>