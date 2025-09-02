<?php
/* @var $this ProjectsKpiController */
/* @var $data ProjectsKpi */
?>

<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id' => $data->id)); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('projects_id')); ?>:</b>
	<?php echo CHtml::encode($data->projects->name); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('kpi')); ?>:</b>
	<?php echo CHtml::encode($data->kpi); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('updated')); ?>:</b>
	<?php echo CHtml::encode($data->updated); ?>
	<br>

	<b><?php echo CHtml::encode($data->getAttributeLabel('initial')); ?>:</b>
	<?php echo CHtml::encode($data->initial); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('target')); ?>:</b>
	<?php echo CHtml::encode($data->target); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('achieved')); ?>:</b>
	<?php echo CHtml::encode($data->achieved); ?>

	<br />


</div>