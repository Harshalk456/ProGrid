<?php
/* @var $this ProjectsController */
/* @var $data Projects */
?>

<div class="view">
	<div class="pull-right">
	<?php // echo Pmp::getFavoriteIcon(true); ?>
        <?php $this->widget('bootstrap.widgets.TbButtonGroup', [
            'size' => 'small', // null, 'large', 'small' or 'mini'
			'encodeLabel' => false,
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => [
                [	
					'label' => Pmp::getFavoriteIcon(UserSettings::isFavorite($data->id, 'projects')),
					'url' => ['UserSettings/toggleFavorite', 'category' => 'projects', 'object_id' => $data->id,
					'encodeLabel' => false,
					'returnUrl' => Yii::app()->request->requestUri, 
			], ],
            ],
        ]); ?>
	</div>

	<b><?php echo CHtml::encode($data->getAttributeLabel('plant_id')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->plant->name), array('/plants/view', 'id' => $data->plant->id)); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->name), array('view', 'id' => $data->id)); ?>
	<?php echo CHtml::link('<i class="icon-pencil"></i>', array("update","id" => $data->id)); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('projects_types_id')); ?>:</b>
	<?php echo CHtml::encode($data->projectsTypes->name); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('change_date')); ?>:</b>
	<?php echo CHtml::encode($data->change_date); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('start_date')); ?>:</b>
	<?php echo CHtml::encode($data->start_date); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('end_date')); ?>:</b>
	<?php echo CHtml::encode($data->end_date); ?>
	|

	<b><?php echo CHtml::encode($data->getAttributeLabel('doi')); ?>:</b>
	<?php echo CHtml::encode($data->doi); ?>
</div>
