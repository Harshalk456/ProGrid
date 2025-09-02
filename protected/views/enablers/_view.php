<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('enablers_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->enablers_id),array('view','id' => $data->enablers_id)); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->name),array('view','id' => $data->enablers_id)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('description')); ?>:</b>
	<?php echo Yii::app()->format->formatMD($data->description); ?>

	<b><?php echo CHtml::encode($data->getAttributeLabel('data_url')); ?>:</b>
	<?php echo Yii::app()->format->formatLink($data->data_url);	?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('category')); ?>:</b>
	<?php echo CHtml::encode($data->category); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('process_owner')); ?>:</b>
	<?php echo CHtml::encode($data->process_owner); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('progress')); ?>:</b>
	<?php echo CHtml::encode($data->progress); ?>
	<br />

</div>