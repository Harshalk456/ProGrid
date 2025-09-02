<div class="view span4" style="min-height:150px;max-height:150px; margin-right:25px; overflow:hidden;">

	<b><?php echo CHtml::encode($data->getAttributeLabel('implementations_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->implementations_id),array('view','id' => $data->implementations_id)); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->name),array('view', 'id' => $data->implementations_id)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('data_url')); ?>:</b>
	<?php echo Yii::app()->format->formatLink($data->data_url); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('plants_id')); ?>:</b>
	<?php echo CHtml::encode($data->plants->name); ?>
	|



	<b><?php echo CHtml::encode($data->getAttributeLabel('start_date')); ?>:</b>
	<?php echo CHtml::encode($data->start_date); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('end_date')); ?>:</b>
	<?php echo CHtml::encode($data->end_date); ?>
	<br /> 

	<b><?php echo CHtml::encode($data->getAttributeLabel('description')); ?>:</b>
	<?php echo CHtml::encode($data->description); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('doi')); ?>:</b>
	<?php echo CHtml::encode($data->doi); ?>
	<br />

	<?php /*

	<b><?php echo CHtml::encode($data->getAttributeLabel('department')); ?>:</b>
	<?php echo CHtml::encode($data->department); ?>
	<br />
	
	<b><?php echo CHtml::encode($data->getAttributeLabel('effort_capacity')); ?>:</b>
	<?php echo CHtml::encode($data->effort_capacity); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('effort_invest')); ?>:</b>
	<?php echo CHtml::encode($data->effort_invest); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('effort_annual')); ?>:</b>
	<?php echo CHtml::encode($data->effort_annual); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('savings_once')); ?>:</b>
	<?php echo CHtml::encode($data->savings_once); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('savings_annual')); ?>:</b>
	<?php echo CHtml::encode($data->savings_annual); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('savings_kpi')); ?>:</b>
	<?php echo CHtml::encode($data->savings_kpi); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('provider')); ?>:</b>
	<?php echo CHtml::encode($data->provider); ?>
	<br />



	*/ ?>
</div>