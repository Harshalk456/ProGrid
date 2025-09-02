<?php
/* @var $this PlantsController */
/* @var $model Plants */

$this->breadcrumbs = array(
	'Plants' => ['index'],
	$model->name,
);

$this->getMenu($model);
?>

<div class="row">
	<div class="span6">
		<h1><?php echo Pmp::getPlantsIconImg($model->id). " " .ucwords($model->orga_level->name)." $model->name"; ?></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', array(
			'model' => 'Plants',
			'filter' => 'active=1',
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttonSize' => 'small',
			'item' => $model,
			'url' => 'plants/view',
		)); ?>
	</div>
</div>

<?php
	$details = $this->widget('bootstrap.widgets.TbDetailView', array(
		'data' => $model,
		'attributes' => array(
			'id',
			'name',
			'longname',
			'orga_level.name:text:Organization Level',
			'division.name:text:Division',
			'bu.name:text:BU',
			array(
				'label' => 'Parent (Relations)',
				'type' => 'raw', 
				'value' => function($data) {
					return CHtml::link($data->parent_plants->name, ['view', 'id' => $data->parent_plants_id]);
			}),
			array(
				'label' => 'Child (Relations)',
				'type' => 'raw', 
				'value' => function($data) {
					$res = "";
					$separator = "";
					foreach ($data->children as $plant) { 
						if ($data->id !== $plant->id) {
							$res.= $separator . CHtml::link($plant->name, ['view', 'id' => $plant->id]); 
							$separator = ", "; 
						}
					}
					return $res;
			}),
			'region',
			'city',
			'country',
			'country_code',
			'local_currency',
			'order_type',
			'cost_level',
			'purpose',
			'latitude',
			'longitude',
			'ru',
			'L2ID',
			'active:boolean',
			'valid_from',
			'valid_until',
			'lft',
			'rgt',
			[
				'name' => 'Plant Network ID',
				'type' => 'raw',
				'value' => function($data) {
					return PlantStrategicFactors::namedSfValue(StrategicFactors::SF_network_id, $data->id);
				}
			],
		),
	), true);

$plantHasProjects = count($model->projects);
$plantHasProducts = count($model->productPlants);
$plantHasBookedHours = count($model->bookedHours);
$plantHasMachines = count($model->machines);
$plantHasItTools = count($model->ittools);
$plantHasContacts = count($model->contacts);
$bookedHoursService = new BookedHoursService;
$plantData = $bookedHoursService->getBookedHoursSumForPlant($model->id);
$plantHasCapexProjects = count($model->capex_projects);

$this->widget('bootstrap.widgets.TbTabs', array(
	'type' => 'tabs',
	'placement' => 'top',
	'tabs' => array(
		array(
			'label' => 'Plant',
			'content' => $details,
			'active' => true,
		),
		array(
			'label' => Yii::t(
				'main',
				'Savings summary'
			),
			'content' => $this->renderPartial('_savingsSummary', array('model' => $model), true),
		),
		array(
			'label' => Yii::t(
				'main',
				'Plant Projects'
			),
			'content' => $this->renderPartial('_plantProjects', array('model' => $model), true),
			'visible' => $plantHasProjects,
		),
		array(
			'label' => Yii::t(
				'main',
				'Contacts'
			),
			'content' => $this->renderPartial('_contacts', array('model' => $model), true),
			'visible' => $plantHasContacts,
		),		
		array(
			'label' => Yii::t(
				'main',
				'Tech-Matrix'
			),
			'content' => $this->renderPartial('_plantProducts', array('model' => $model), true),
			'visible' => $plantHasProducts,
		),
		array(
			'label' => Yii::t(
				'main',
				'Production Technologies'
			),
			'content' => $this->renderPartial('_plantProductionTechnologies', array('plantData' => $plantData), true),
			'visible' => $plantHasBookedHours,
		),
		array(
			'label' => Yii::t(
				'main',
				'Machines'
			),
			'content' => $this->renderPartial('_plantMachines', array('model' => $model), true),
			'visible' => $plantHasMachines,
		),
		array(
			'label' => Yii::t(
				'main',
				'IT Tools'
			),
			'content' => $this->renderPartial('_itTools', array('model' => $model), true),
			'visible' => $plantHasItTools,
		),
		array(
			'label' => Yii::t(
				'main',
				'Capex Projects',
			),
			'content' => $this->renderPartial('_capexProjects', array('model' => $model), true),
			'visible' => $plantHasCapexProjects
		),
	),
)); 

// we deactivitare global KPI view for now but leave the code here for later reactivations
if (false && PlantKpi::model()->countByAttributes(array('plants_id' => $model->id)) > 0) {
	echo "<h2>KPI's for plant</h2>\n";
	$dataProvider = new CActiveDataProvider('PlantKpi', array(
		'criteria' => array(
			'condition' => "plants_id='" . $model->id . "'",
			'order' => 'year desc, kpi_id ASC, month desc',
		),
		'pagination' => array(
			'pageSize' => 15,
		),
	));
	$this->widget('bootstrap.widgets.TbGridView', array(
		'dataProvider' => $dataProvider,
		'type' => 'striped',
		'columns' => array(
			'kpi.name',
			'year',
			'month',
			'value',
		),
		'pager' => [
			'class' => 'bootstrap.widgets.TbPager',
			'htmlOptions' => ['class' => 'pagination-progrid'],
		],
	));
}
?>
