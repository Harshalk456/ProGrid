<div class="view">

	<b><?php echo CHtml::encode($data->getAttributeLabel('usecases_id')); ?>:</b>
	<?php echo CHtml::encode($data->usecases_id); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->name), array('view', 'id' => $data->usecases_id)); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('department')); ?>:</b>
	<?php foreach ($data->department as $d) echo Ytk::encodeInfo($d)." "; ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('data_url')); ?>:</b>
	<?php echo Yii::app()->format->formatLink($data->data_url);	?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('related_program')); ?>:</b>
	<?php echo CHtml::encode($data->related_program); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('digi_stage')); ?>:</b>
	<?php echo CHtml::encode($data->digiStage); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('description')); ?>:</b>
	<?php echo Yii::app()->format->formatMD($data->description); ?>
</div>
