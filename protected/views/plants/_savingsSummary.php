<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'ProjectCount',
		'SavingsTarget:cur:Current Saving Potential',
		'TargetDoi1:cur',
		'TargetDoi2:cur',
		'TargetDoi3:cur',
		'TargetDoi4:cur',
		'TargetDoi5:cur',
		[
			'name' => 'Savings Target until '.Pmp::currentYear,
			'value' => function($data) {
				return number_format($data->getCostSavingTarget(Pmp::currentYear), 2); 
			},
		],
	),
)); ?>