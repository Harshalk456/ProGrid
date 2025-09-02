<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('digitechnologies_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->digitechnologies_id),array('view','id' => $data->digitechnologies_id)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>
	<?php echo CHtml::encode($data->name); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('description')); ?>:</b>
	<?php echo CHtml::encode($data->description); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('data_url')); ?>:</b>
	<?php echo Yii::app()->format->formatLink($data->data_url);	?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('category')); ?>:</b>
	<?php echo CHtml::encode($data->category); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('provider')); ?>:</b>
	<?php echo CHtml::encode($data->provider); ?>
	<br />

</div>