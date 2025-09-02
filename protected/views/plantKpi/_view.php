<?php
/* @var $this PlantKpiController */
/* @var $data PlantKpi */
?>

<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id' => $data->id)); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('plants_id')); ?>:</b>
	<?php echo CHtml::encode($data->plants->name); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('kpi_id')); ?>:</b>
	<?php echo CHtml::encode($data->kpi->name); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('year')); ?>:</b>
	<?php echo CHtml::encode($data->year); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('month')); ?>:</b>
	<?php echo CHtml::encode($data->month); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('value')); ?>:</b>
	<?php echo CHtml::encode($data->value); ?>


</div>