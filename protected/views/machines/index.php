<?php
/* @var $this ProjectsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
    'Machines',
);

$this->menu = array(
    array('label' => 'Create Machines', 'url' => ['create']),
    array('label' => 'Download Machines with Tags', 'url' => ['download']),
    array('label' => 'IIoT Overview', 'url' => ['iiot']),
    array('label' => 'Manage Machines', 'url' => ['admin']),
    array('label' => 'Machines Charts', 'url' => ['technicalCharts']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this)." Machine List"; ?></h1><br/>

<?php $form = $this->beginWidget('CActiveForm', ['method' => 'GET', 'action' => ['machines/index']]);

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
        'class' => 'span3 input-large input-chart',
    ]
);

// Submit button
$this->widget('bootstrap.widgets.TbButton', [
    'buttonType' => 'submit',
    'icon' => 'icon-filter customize-icon-label',
    'label' => 'Filter',
    'htmlOptions' => ['class' => 'btn-progrid-primary'],   
]);

// Generating a reset button
echo CHtml::link(
    '<i class="icon-remove-circle customize-icon-label"></i> Reset filter',
    ['/machines/index'],
    [
        'class' => 'btn btn-progrid-primary',
        'style' => 'margin-left: 5px',
        'icon' => 'remove-circle',
    ]);

$this->endWidget();

// echo "<h1>Summary</h1>";
echo '<div class="row-fluid">';
    echo CHtml::tag('div', ['class' => 'span3 chart site-charter-chart', 'style' => 'position:static; height:60px;'], "Number of machines: ".Machines::model()->count());
    echo CHtml::tag('div', ['class' => 'span3 chart site-charter-chart', 'style' => 'position:static; height:60px;'], "Plants with machines: ".count(Machines::model()->findAll(['select' => 'plant_id', 'distinct' => true])));
    echo CHtml::tag('div', ['class' => 'span3 chart site-charter-chart', 'style' => 'position:static; height:60px;'], "Original CAPEX value: ".number_format(Machines::model()->findBySql('select sum(`original_capex`) as `original_capex` from machines', [])->original_capex,2)." EUR");
    echo CHtml::tag('div', ['class' => 'span3 chart site-charter-chart', 'style' => 'position:static; height:60px;'], "Average Age: ".number_format(date("Y")-Machines::model()->findBySql('select AVG(`fabrication_year`) as `fabrication_year` from machines', [])->fabrication_year,1));
echo '</div>';

$this->widget('bootstrap.widgets.TbGridView', [
    'dataProvider' => $dataProvider,
    'htmlOptions' => ['class' => 'overflow'],
	'template' => Ytk::paginationTemplate(),
    'type' => 'striped',
    // 'summaryText' => 'Total number of entries: ' . Machines::model()->count(),
    'columns' => [
        [
            'name' => 'Plant Name',
            'htmlOptions' => ['width' => '10%'],
            'type' => 'raw',
            'value' => function ($data) {
                echo CHtml::link($data->name, ['/plants/view', 'id' => $data->id]);
            },
        ],
        [
            'name' => 'Status',
            'htmlOptions' => ['width' => '10%'],
            'type' => 'raw',
            'value' => function ($data) {
                if (count($data->machines)) {
                    echo '<span class="alert alert-success"><i class="icon-ok"></i></span>';
                } else {
                    echo '<span class="alert alert-error"><i class="icon-remove"></i></span>';
                }
            },
        ],
        [
            'name' => 'Number of machines',
            'htmlOptions' => ['width' => '10%'],
            'type' => 'raw',
            'value' => function ($data) {
                echo count($data->machines); 
            },
        ],
        [
            'name' => 'List of Machines',
            'htmlOptions' => ['width' => '30%'],
            'type' => 'raw',
            'value' => function ($data) {
                if (count($data->machines) == 0) {
                    echo '<span class="muted">N/A</span>';
                } else {
                    if (count($data->machines) > 2) {
                        echo '<div ><a id="machine-list-toggle" data-toggle="collapse" data-target="#machines-' . $data->id . '">See more <i class="icon-chevron-down customize-icon-label"></i></a></div>';
                        echo '<div class="clearfix"></div>';
                        echo '<div id="machines-' . $data->id . '" class="collapse" style="min-height:40px;">';
                    }

                    foreach ($data->machines as $machine) {
                        echo CHtml::link($machine->machine_name, ['/machines/view', 'id' => $machine->machine_id]) . '<br/>';
                    }

                    if (count($data->machines) > 2) {
                        echo '</div>';
                    }
                }
            },
        ],
        [
            'name' => 'Production Activities',
            'htmlOptions' => ['width' => '25%'],
            'type' => 'raw',
            'value' => function ($data) {
                $activities = Machines::model()->getProductionActivitiesForMachinesByPlant($data->id);

                if (count($activities) > 2) {
                    echo '<div ><a id="activities-list-toggle" data-toggle="collapse" data-target="#activities-' . $data->id . '">See more <i class="icon-chevron-down"></i></a></div>';
                    echo '<div class="clearfix"></div>';
                    echo '<div id="activities-' . $data->id . '" class="collapse" style="min-height:40px;">';
                }

                foreach ($activities as $activity) {
                    echo $activity . '<br/>';
                }

                if (count($activities) > 2) {
                    echo '</div>';
                }
            },
        ],
        [
            'name' => 'Contact Person',
            'htmlOptions' => ['width' => '10%'],
            'type' => 'raw',
            'value' => function ($data) {
                $plantHelper = new PlantHelper;
                $siteContact = $plantHelper->getSiteControllerData($data->id);

                echo $siteContact->email ?? 'N/A';
            },
        ],
        [
            'name' => 'Action',
            'htmlOptions' => ['width' => '10%'],
            'type' => 'raw',
            'value' => function ($data) {
                $plantHelper = new PlantHelper;
                $siteContact = $plantHelper->getSiteControllerData($data->id);

                echo !empty($siteContact->email) ? '<a href="mailto:' . $siteContact->email . '"><i class="icon-envelope"></i></a>' : '<i class=" icon-ban-circle"><i/>';
            },
        ],
    ],
    'pager' => [
		'class' => 'bootstrap.widgets.TbPager',
		'htmlOptions' => ['class' => 'pagination-progrid'],
	],
])
?>
