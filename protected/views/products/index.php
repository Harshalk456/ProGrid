<?php
/* @var $this ProductsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
    'Technology Matrix',
];

$this->menu = [
    ['label' => 'Add New Technology Matrix', 'url' => ['create']],
    ['label' => 'Manage Technology Matrixes', 'url' => ['admin']],
    ['label' => 'Progression Report', 'url' => ['report'], 'visible' => UserIdentity::canSeeTechMatrixReport()],
    ['label' => 'Technology Matrixes Charts', 'url' => ['charts']],
    ['label' => 'Production Technologies Split', 'url' => ['prodTechnologies']],
];
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Technology Matrix</h1>

<?php $form = $this->beginWidget('CActiveForm', ['method' => 'GET', 'action' => ['products/index']]);

// Activity Filter dropdown
echo CHtml::dropDownList(
    'activityFilter',
    $_GET['activityFilter'] ?? '',
    CHtml::listdata(
        ProductionTechnologies::model()->findAll(
            [
                'select' => 'production_activity',
                'distinct' => true,
                'order' => 'production_activity ASC',
            ]
        ),
        'production_activity',
        'production_activity'
    ), [
        'prompt' => 'Filter by Production Activity',
        'class' => 'input-xlarge',
    ]
);

// Division Filter Dropdown
echo CHtml::dropDownList(
    'divisionFilter',
    $_GET['divisionFilter'] ?? '',
    Plants::filterKeyValue('all', 'name', 'name', Plants::division),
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
    ['/products/index'],
    [
        'class' => 'btn btn-progrid-primary',
        'style' => 'margin-left: 5px',
        'icon' => 'remove-circle',
    ]);

$this->endWidget();

$this->widget('CopyButton', [
    'buttonClass' => 'machines_analysis btn-progrid-primary',
    'displayPrompt' => true,
]);


$this->widget('bootstrap.widgets.TbGridView', [
    'dataProvider' => $dataProvider,
    'type' => 'striped',
    'summaryText' => 'Total number of entries: ' . Products::model()->count(),
    'columns' => [
        [
            'name' => 'Plant Name',
            'htmlOptions' => ['width' => '15%'],
            'type' => 'raw',
            'value' => function ($data) {
                echo CHtml::link($data->name, ['/plants/view', 'id' => $data->id]);
            },
        ],
        [
            'name' => 'Total Hours Reported in ProGrid',
            'htmlOptions' => ['width' => '15%'],
            'value' => function ($data) {
                $productsService = new ProductsService;
                echo $productsService->getSumOfYearlyBookedHoursForPlant($data->id);
            },
        ],
        [
            'name' => 'Status',
            'htmlOptions' => ['width' => '10%'],
            'type' => 'raw',
            'value' => function ($data) {
                if (Products::model()->getProductsForPlant($data->id)) {
                    echo '<span class="alert alert-success"><i class="icon-ok"></i></span>';
                } else {
                    echo '<span class="alert alert-error"><i class="icon-remove"></i></span>';
                }
            },
        ],
        [
            'name' => 'Tech-Matrix Entries',
            'htmlOptions' => ['width' => '10%'],
            'value' => function ($data) {
                echo count(Products::model()->getProductsForPlant($data->id));
            },
        ],
        [
            'name' => 'Product List',
            'htmlOptions' => ['class' => 'productsList'],
            'htmlOptions' => ['width' => '25%'],
            'value' => function ($data) {
                $products = Products::model()->getProductsForPlant($data->id);
                if (!$products) {
                    echo '<span class="muted">N/A</span>';
                } else {
                    foreach ($products as $product) {
                        echo CHtml::link($product['name'], ['/products/view', 'id' => $product['id']]) . '<br/>';

                    }
                }
            },
        ],
        [
            'name' => 'Production Activities as % of Booked internal hours in GPR ',
            'type' => 'raw',
            'htmlOptions' => ['width' => '25%'],
            'value' => function ($data) {
                $service = new ProductionTechnologiesService;
                $productionTechnologies = array_unique(array_column(Products::model()->getProductsTechnologiesForPlant($data->id), 'production_activity'));
                $activitiesAndHours = $service->getHoursForProductionActivity($data->id);

                if (!$productionTechnologies || !PlantKpi::getKpiNewest(139, $data->id)) {
                    echo '<span class="muted">N/A</span>';
                } else {
                    // Kpi=139 -> Booked internal hours for plant
                    $items = PlantKpi::getKpiNewest(139, $data->id);
                    $kpiAsNumber = (float)$items[0]->value;

                    foreach ($productionTechnologies as $technology) {
                        $percentage = ($activitiesAndHours[$technology] / $kpiAsNumber) * 100;
                        echo '<p class="percentage-activity-name">' . $technology . '</p>';
                        echo '<div class="progress progress-success">';
                        echo '<div class="bar" style="color: black; width:' . round($percentage, 2) . '%">' . round($percentage, 2) . '%</div>';
                        echo '</div>';
                    }
                }
            },
        ],
    ],
    'pager' => [
        'class' => 'bootstrap.widgets.TbPager',
        'htmlOptions' => ['class' => 'pagination-progrid'],
        'displayFirstAndLast' => true,
    ],
]);?>
