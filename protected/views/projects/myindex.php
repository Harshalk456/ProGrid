<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Projects' => ['index'],
	'My Projects',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this)." My Projects"; ?> <small>at Homeplant</small></h1>
<?php
echo CHtml::link('Download My Projects', array('projects/download', 'download' => 1, 'homeplants' => 1), ['class' => 'btn btn-progrid-primary pull-right']);
$plants_id = UserHelper::getUserHomeplants();
if (count($plants_id)) {
	$plants = Plants::model()->findAll("id IN (".implode(",", $plants_id).")");
	echo "at my Homeplants: ";
	foreach ($plants as $plant) {
		echo CHtml::link($plant->name, ['plants/view', 'id' => $plant->id]).", ";
	}
}
?>

<?php $this->widget('bootstrap.widgets.TbListView', [
	'dataProvider' => $dataProvider,
	'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
		'displayFirstAndLast' => true,
	], 	
	'itemView' => '_view',
]); ?>

<h1><?php echo Pmp::getFavoriteIcon(true)." My Projects"; ?> <small>Favorites</small></h1>
<?php
	$us = UserSettings::model()->findByAttributes(['user_id' => Yii::app()->user->id, 'category' => 'projects']);
	if ($us) {
		$criteria = new CDbCriteria;
		$criteria->addInCondition('id', $us->settings);
		$dp = new CActiveDataProvider('Projects', ['criteria' => $criteria]); //, $criteria); //Projects::model()->findAll("id IN (".implode(",", $us->settings).")"));

		$this->widget('bootstrap.widgets.TbListView', [
			'dataProvider' => $dp,
			'pager' => [
				'class' => 'bootstrap.widgets.TbPager',
				'htmlOptions' => ['class' => 'pagination-progrid'],
				'displayFirstAndLast' => true,
			], 	
			'itemView' => '_view',
		]); 
	}
?>
