<?php
/* @var $this PlantsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Plants',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this)." Plants"; ?></h1>

<?php // show plants in different ways on tabs; NOTE: We pass $dataProvider to all views but most views use a custom data query!
$this->widget('bootstrap.widgets.TbTabs', array(
	'type' => 'tabs',
	'placement' => 'top',
	'tabs' => array(
		array(
			'label' => 'by Division',
			'content' => $this->renderPartial('_listByDivision', array('dataProvider' => $dataProvider), true),
			'active' => true,
		),
		array(
			'label' => "by BU",
			'content' => $this->renderPartial('_listByBU', array('dataProvider' => $dataProvider), true),
		),
		array(
			'label' => "by Category",
			'content' => $this->renderPartial('_listByCategory', array('dataProvider' => $dataProvider), true),
			'visible' => UserIdentity::hasRole(['leancoordinator']),
		),
		array(
			'label' => "by Region",
			'content' => $this->renderPartial('_listByRegion', array('dataProvider' => $dataProvider), true),
		),		
		array(
			'label' => "List",
			'content' => $this->widget('bootstrap.widgets.TbListView', array(
				'dataProvider' => $dataProvider,
				'itemView' => '_view',
                'pager' => [
                    'class' => 'bootstrap.widgets.TbPager',
                    'htmlOptions' => ['class' => 'pagination-progrid'],
                ],
			), true),
		),
	),
));?>
