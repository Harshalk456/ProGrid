<?php
    $this->breadcrumbs = array(
        'Plants' => ['index'],
        $model->name => array('view', 'id' => $model->id),
        'Machines',
    ); 
?>

<div class="row-fluid">
    <div class="span4">
        <?php $this->widget('bootstrap.widgets.TbBreadcrumbs', ['links' => $this->breadcrumbs]); 
           $this->breadcrumbs = null;
        ?>
    </div>
    <div class="pull-right">
    <?php $this->widget('bootstrap.widgets.TbButtonGroup', [
        'size' => 'small', // null, 'large', 'small' or 'mini'
        'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'htmlOptions' => ['class' => 'filter-btn'],
        'buttons' => [
            ['label' => 'Lean', 'url' => ['plants/lean', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Digi', 'url' => ['plants/digi', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Usecases', 'url' => ['plants/usecasesDashboard', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Automation', 'url' => ['plants/automationDashboard', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Charter', 'url' => ['plants/sitecharter', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Advanced', 'url' => ['plants/sitecharter2', 'id' => $model->id], 'htmlOptions' => [], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])], 
            ['label' => 'Assessment', 'url' => ['plants/siteAssessment', 'id' => $model->id], 'htmlOptions' => [], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])],
            ['label' => 'Machine', 'url' => ['plants/machineParkOverview', 'id' => $model->id], 'htmlOptions' => ['class' => 'disabled']],
            ['label' => 'Product', 'url' => ['plants/productsOverview', 'id' => $model->id], 'htmlOptions' => []] ,
        ],
    ]);?>
    </div>
</div>

<?php
    $dataForSelect = CHtml::listdata(ProductionTechnologies::model()->findAll(
        ['order' => 'production_activity ASC, activity_name ASC']),
        'production_technology_id',
        'activity_name',
        'production_activity'
    );
    // load plugin required for this page
    Yii::app()->ytk->register('chartjs');
 ?>

<div class="row-fluid">
	<div class="span6">
		<h1><?php echo Pmp::getPlantsIconImg($model->id). " $model->name "; ?><small>Machine Park Overview</small></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', array(
			'model' => 'Plants',
            'filter' => 'active=1 AND orga_level_id='.Plants::plant,
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttonSize' => 'small',
			'item' => $model,
			'url' => 'plants/machineParkOverview',
            'links' => true,
		)); ?>
	</div>
</div>

<div class="row-fluid">
    <div class="pull-right">
        <b>Fitlers:</b>
        <?php echo CHtml::dropDownList(
            'machine-park-technology-select', 
            $technologyId, 
            $dataForSelect, 
            [
                'id' => 'machine-park-technology-filter', 
                'prompt' => 'Filter by production technology',
                'style' => "margin-right:10px;"
            ]);

            echo CHtml::dropDownList(
                'year',
                $yearFilter,
                CHtml::listdata(
                    MachineDetails::model()->findAll(
                        [
                            'select' => 'year',
                            'distinct' => true,
                            'order' => 'year ASC',
                        ]
                    ),
                    'year',
                    'year'
                ), [
                    'id' => 'machine-park-year-filter',
                    'prompt' => 'Filter by year',
                ]
            );
        ?>
    </div>
</div>
</br>

<?php $machinesService = new MachinesService;

//Looking to set the active tab based on the populated arrays
$tabsArray = [$machinesUtilizedHours, $machinesAge, $machinesDepreciation, $machinesCapexValue];
$activeTab = $machinesService->setActiveTab($tabsArray);

// If plant has no data entered, display incentive message
if (
    empty($machinesUtilizedHours) &&
    empty($machinesAge) &&
    empty($machinesDepreciation) &&
    empty($machinesCapexValue)
) {
    echo "<p>Currently there is no data to show for this plant. You can actively contribute to enriching this data by adding machine data.</p>";
} else { 
    $this->widget('bootstrap.widgets.TbTabs', array(
        'type' => 'tabs',
        'id' => 'park-overview-tabs',
        'placement' => 'top',
        'tabs' => array(
            array(
                'label' => Yii::t(
                    'main',
                    'Machines Utilized Hours'
                ),
                'content' => $this->renderPartial('_machinesUtilizedHoursChart', array('machinesUtilizedHours' => $machinesUtilizedHours), true),
                'visible' => !empty($machinesUtilizedHours),
                'active' => (!is_null($activeTab) && $activeTab === 0) ? true : false,
            ),
            array(
                'label' => Yii::t(
                    'main',
                    'Machines Age',
                ),
                'content' => $this->renderPartial('_machinesAgeChart', array('machinesAge' => $machinesAge), true),
                'visible' => !empty($machinesAge),
                'active' => (!is_null($activeTab) && $activeTab === 1) ? true : false,
            ),
            array(
                'label' => Yii::t(
                    'main',
                    'Machines Depreciation'
                ),
                'content' => $this->renderPartial('_machinesDepreciationChart', array('machinesDepreciation' => $machinesDepreciation), true),
                'visible' => !empty($machinesDepreciation),
                'active' => (!is_null($activeTab) && $activeTab === 2) ? true : false,
            ),
            array(
                'label' => Yii::t(
                    'main',
                    'Machines Capex Value'
                ),
                'content' => $this->renderPartial('_machinesValueChart', array('machinesCapexValue' => $machinesCapexValue), true),
                'visible' => !empty($machinesCapexValue),
                'active' => (!is_null($activeTab) && $activeTab === 3) ? true : false,
            ),
            array(
                'label' => Yii::t(
                    'main',
                    'Machines Maintenance Value'
                ),
                'content' => $this->renderPartial('_machinesMaintenanceChart', array('machinesMaintenanceValue' => $machinesMaintenanceValue), true),
                'visible' => !empty($machinesMaintenanceValue),
                'active' => (!is_null($activeTab) && $activeTab === 4) ? true : false,
            ),
        ),
    ));
}
?>

<script src="js/helpers/urlHelper.js"></script>
<script src="js/machines/machineParkPage.js"></script>
<script src="js/machines/machineParkCharts.js"></script>