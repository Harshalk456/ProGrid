<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id' => $data->id)); ?>
	| 
	
	<b><?php echo CHtml::encode($data->getAttributeLabel('plants_id')); ?>:</b>
	<?php echo CHtml::encode($data->plants->name); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>
	<?php echo CHtml::encode($data->name); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('longname')); ?>:</b>
	<?php echo CHtml::encode($data->longname); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('category')); ?>:</b>
	<?php echo CHtml::encode($data->category); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('erp_connected')); ?>:</b>
	<?php echo CHtml::encode($data->erp_connected); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('updated')); ?>:</b>
	<?php echo CHtml::encode(date("h:m, d.m.Y ",$data->updated)); ?>
	<br />

</div>