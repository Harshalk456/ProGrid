<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('knowledgebase_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->knowledgebase_id), ['view', 'id' => $data->knowledgebase_id]); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('model')); ?>:</b>
	<?php echo CHtml::encode($data->model); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('src_id')); ?>:</b>
	<?php echo CHtml::encode($data->src_id); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('embedding_model')); ?>:</b>
	<?php echo CHtml::encode($data->embedding_model); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('updated_at')); ?>:</b>
	<?php echo CHtml::encode($data->updated_at); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('embedding')); ?>:</b>
	<?php echo CHtml::encode(substr(json_encode($data->embedding),0,80)); ?>...
	<br />

</div>