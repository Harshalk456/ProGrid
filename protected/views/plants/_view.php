<?php
/* @var $this PlantsController */
/* @var $data Plants */
?>

<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id' => $data->id)); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->name), array('view', 'id' => $data->id)); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('longname')); ?>:</b>
	<?php echo CHtml::encode($data->longname); ?>
	|

	<b><?php echo CHtml::encode('Division'); ?>:</b>
	<?php echo CHtml::encode($data->divisionname ?? ""); ?>
	|

	<b><?php echo CHtml::encode('BU'); ?>:</b>
	<?php echo CHtml::encode($data->buname ?? ""); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('city')); ?>:</b>
	<?php echo CHtml::encode($data->city); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('country')); ?>:</b>
	<?php echo CHtml::encode($data->country); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('ru')); ?>:</b>
	<?php echo CHtml::encode($data->ru); ?>
	<br />

</div>