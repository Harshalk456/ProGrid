<?php
/* @var $this MachinesIiotController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Machine IIOT',
];

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Machines IIoT</h1>

<?php $this->widget('bootstrap.widgets.TbListView', [
	'dataProvider' => $dataProvider,
	'template' => Ytk::paginationTemplate(),
    'pager' => [
        'class' => 'bootstrap.widgets.TbPager',
        'htmlOptions' => ['class' => 'pagination-progrid'],
        'displayFirstAndLast' => true,
    ],
	'itemView' => '_view',
]); ?>
