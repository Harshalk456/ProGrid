<?php
/* @var $this ProjectsMilestonesController */
/* @var $data ProjectsMilestones */
?>

<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->id), array('view', 'id' => $data->id)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('project_id')); ?>:</b>
	<?php echo CHtml::encode($data->project->name); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('milestone_no')); ?>:</b>
	<?php echo CHtml::encode($data->milestone_no); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('deliverables')); ?>:</b>
	<?php echo CHtml::encode($data->deliverables); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('target')); ?>:</b>
	<?php echo CHtml::encode($data->target); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('expected')); ?>:</b>
	<?php echo CHtml::encode($data->expected); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('status')); ?>:</b>
	<?php echo CHtml::encode($data->status); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('changed')); ?>:</b>
	<?php echo CHtml::encode($data->changed); ?>
	<br />


</div>