<?php
$this->breadcrumbs = [
    'Technology Matrix' => ['index'],
    'Production Technology Split',
];

// load plugin required for this page
Yii::app()->ytk->register('chartjs');
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Production Technology Split</h1>

<?php
$form = $this->beginWidget('CActiveForm', ['method' => 'GET', 'action' => ['products/prodTechnologies']]);

// Activity Filter dropdown
echo CHtml::dropDownList(
    'activityFilter',
    $_GET['activityFilter'] ?? '',
    CHtml::listdata(
        ProductionTechnologies::model()->findAll([
            'order' => 'production_activity ASC, activity_name ASC'
        ]),
        'production_technology_id',
        'activity_name',
        'production_activity'
    ),
    [
        'prompt' => 'Filter by Production Activity',
        'class' => 'input-xlarge',
    ]
);

// Division Filter Dropdown
echo CHtml::dropDownList(
    'divisionFilter',
    $_GET['divisionFilter'] ?? '',
    Plants::filterColumn('all', 'name', Plants::division),
    [
        'prompt' => 'Filter by Division',
        'class' => 'input-large',
    ]
);

// Submit button
$this->widget('bootstrap.widgets.TbButton', [
    'buttonType' => 'submit',
    'icon' => 'icon-filter customize-icon-label',
    'label' => 'Filter',
    'htmlOptions' => ['class' => 'btn-progrid-primary'],
]);

echo CHtml::link(
    '<i class="icon-remove-circle customize-icon-label"></i> Reset filter',
    ['/products/prodTechnologies'],
    [
        'class' => 'btn btn-progrid-primary',
        'style' => 'margin-left: 5px',
        'icon' => 'remove-circle',
    ]
);

$message = '';
$technologyIdSelected = ProductionTechnologies::model()->find('production_technology_id = :production_technology_id', array(':production_technology_id' => $activityFilter));

if ($technologyIdSelected && (!empty($_GET['divisionFilter']))) {
    $message = 'You are viewing booked hours per plant, for the following production technology: <b>' . $technologyIdSelected->activity_name . '</b> and division :<b>' . $_GET['divisionFilter'] . '</b>';
} elseif ($technologyIdSelected) {
    $message = 'You are viewing booked hours per plant, for the following production technology: <b>' . $technologyIdSelected->activity_name . '</b>';
} elseif (!empty($_GET['divisionFilter'])) {
    $message = 'You are viewing booked hours per plant, for the following division: <b>' . $_GET['divisionFilter'] . '</b>';
}

$this->endWidget(); ?>

<div class="span12">
    <p><?php echo $message; ?></p>
</div>
<div class="span12">
    <canvas id="productTechnologyChart"></canvas>
</div>

<script type="text/javascript">
    var productionTechnologyLabels = <?php echo json_encode($labels); ?>;
    var productionTechnologyDatasets = <?php echo json_encode($datasets); ?>;
</script>
<script src="js/helpers/urlHelper.js"></script>
<script src="js/products/productionTechnologiesChart.js"></script>