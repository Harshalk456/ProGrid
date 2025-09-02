<?php
$this->breadcrumbs = [
    'Plants' => ['index'],
    $model->name =>['view', 'id' => $model->id],
    'Products',
];
// load plugin required for this page
Yii::app()->ytk->register('chartjs');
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
            ['label' => 'Machine', 'url' => ['plants/machineParkOverview', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Product', 'url' => ['plants/productsOverview', 'id' => $model->id], 'htmlOptions' => ['class' => 'disabled']] ,
        ],
    ]);?>
    </div>
</div>

<div class="row-fluid">
	<div class="span6">
		<h1><?php echo Pmp::getPlantsIconImg($model->id). " $model->name "; ?><small>Products Overview</small></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', array(
			'model' => 'Plants',
            'filter' => 'active=1 AND orga_level_id='.Plants::plant,
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttonSize' => 'small',
			'item' => $model,
			'url' => 'plants/productsOverview',
            'links' => true,
		)); ?>
	</div>
</div>

<?php
$productsService = new ProductsService;

//Looking to set the active tab based on the populated arrays
$tabsArray = [$productTechnologies, $productYearlyHours, $productQuantities];
$activeTab = $productsService->setActiveTab($tabsArray);

// If plant has no data entered, display incentive message
if (
    empty($productTechnologies) &&
    empty($productYearlyHours) &&
    empty($productQuantities)
) {
    echo "<p>Currently there is no data to show for this plant. You can actively contribute to enriching this data by adding product data.</p>";
} else {
    $this->widget('bootstrap.widgets.TbTabs', array(
        'type' => 'tabs',
        'placement' => 'top',
        'tabs' => array(
            array(
                'label' => Yii::t(
                    'main',
                    'Production Technologies Overview in Tech-Matrix'
                ),
                'content' => $this->renderPartial('_productTechnologiesChart', array(
                    'productTechnologies' => $productTechnologies,
                    'technologyId' => $technologyId,
                    'plantId' => $model->id,
                ), true),
                'visible' => !empty($productTechnologies),
                'active' => (!is_null($activeTab) && $activeTab === 0) ? true : false,
            ),
            array(
                'label' => Yii::t(
                    'main',
                    'Yearly Booked Hours Overview in Tech-Matrix'
                ),
                'content' => $this->renderPartial('_productYearlyHoursChart', array('productYearlyHours' => $productYearlyHours), true),
                'visible' => !empty($productYearlyHours),
                'active' => (!is_null($activeTab) && $activeTab === 1) ? true : false,
            ),
            array(
                'label' => Yii::t(
                    'main',
                    'Quantity Overview in Tech-Matrix'
                ),
                'content' => $this->renderPartial('_productQuantitiesChart', array('productQuantities' => $productQuantities), true),
                'visible' => !empty($productQuantities),
                'active' => (!is_null($activeTab) && $activeTab === 2) ? true : false,
            ),
        ),
    ));
} ?>

<script src="js/helpers/urlHelper.js"></script>
<script src="js/products/productCharts.js"></script>
<script src="js/products/productOverviewPage.js"></script>