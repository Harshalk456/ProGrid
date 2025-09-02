<?php
/* @var $this MachinesIiotController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Machine IIoT' => ['index'],
	'Manage',
];

$this->getMenu();

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('machines-iiot-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Manage Machine IIoT</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search', '#', ['class' => 'search-button btn']); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search', [
	'model' => $model,
]); ?>
</div><!-- search-form -->

<div style="aoverflow-y: auto">
<?php $this->widget('bootstrap.widgets.TbGridView', [
	'id' => 'machines-iiot-grid',
	'dataProvider' => $model->search(),
	'filter' => $model,
	'template' => Ytk::paginationTemplate(),
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	],
	'columns' => [
		// 'machines_iiot_id',
		'machines.machine_name',
		// 'department',
		// 'building',
		'iiotDeviceId',
		'displayName',
		'iiotConnectivityType:text:Conn Type',
		'iiotTopic:text:Topic',
		'iiotVirtualDevice:boolean:Virt?',
		'iiotMAC:text:MAC',
		'iiotIp:text:IP',
		'iiotVlan:text:VLAN',
		'iiotIsConnected:boolean:Conn?',
		'iiotIsAvailable:boolean:Avail?',
		'iiotIsIpReserved:boolean:IP Res?',
		[
			'class' => 'bootstrap.widgets.TbButtonColumn',
		],
	],
]); ?>
</div>