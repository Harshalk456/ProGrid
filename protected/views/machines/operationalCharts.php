<?php $this->renderPartial('_chartsHeader', ['machinesService' => $machinesService]); ?>

<?php $messageCounter = count($machinesForChart) > 0 ? 'Your are viewing ' . count($machinesForChart) . ' results' : ''; ?>

<p><b>Filters:</b></p>
<div class="row-fluid">
    <?php $form = $this->beginWidget('CActiveForm', ['method' => 'GET', 'action' => ['machines/operationalCharts']]);

        // Region filter
        echo CHtml::dropDownList(
            'region',
            $_GET['region'] ?? '',
            CHtml::listdata(
                Plants::model()->findAll(
                    [
                        'select' => 'region',
                        'distinct' => true,
                        'order' => 'region ASC',
                    ]
                ),
                'region',
                'region'
            ), [
                'prompt' => 'Filter by Region',
                'class' => 'span2 input-large input-chart',
            ]
        );

        // Business unit filter
        echo CHtml::dropDownList(
            'businessUnit',
            $_GET['businessUnit'] ?? '',
            Plants::filterKeyValue('all', 'name', 'name', Plants::BU),
            [
                'prompt' => 'Filter by Business Unit',
                'class' => 'span3 input-xlarge input-chart',
            ]
        );

        // Division filter
        echo CHtml::dropDownList(
            'division',
            $_GET['division'] ?? '',
            Plants::filterKeyValue('all', 'name', 'name', Plants::division),
            [
                'prompt' => 'Filter by Division',
                'class' => 'span2 input-large input-chart',
            ]
        );

        // Plant name filter
        echo CHtml::dropDownList(
            'plantId',
            $_GET['plantId'] ?? '',
            Plants::filterColumn('all','name', Plants::plant),
            [
                'prompt' => 'Filter by Plant Name',
                'class' => 'span3 input-large input-chart',
            ]
        );

        echo CHtml::dropDownList(
            'year',
            $_GET['year'] ?? '',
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
                'prompt' => 'Search by Year',
                'class' => 'span2 input-large input-chart',
            ]
        );
        
        echo '</div><div class="row-fluid">';

         // Depreciation time Filter
        echo CHtml::dropDownList(
            'deprecTime',
            $_GET['deprecTime'] ?? '',
            [
                '1' => '0',
                '2' => '1',
                '3' => '2 < 10',
                '4' => '> 10',
            ], [
                'prompt' => 'Search by Remaining Depreciation Time',
                'class' => 'span3 input-large input-chart',
            ]
        );
        
        echo CHtml::dropDownList(
            'bookedValue',
            $_GET['bookedValue'] ?? '',
            [
                '1' => '< 1000',
                '2' => '1000 - 50000',
                '3' => '> 50000',
            ], [
                'prompt' => 'Search by Remaining Booked Value',
                'class' => 'span3 input-large input-chart',
            ]
        );

        echo CHtml::dropDownList(
            'original_capex',
            $_GET['original_capex'] ?? '',
            [
                '1' => '< 50000',
                '2' => '50000 - 250000',
                '3' => '250000 - 1000000',
                '4' => '> 1000000',
            ], [
                'prompt' => 'Search by Original Capex Value',
                'class' => 'span3 input-large input-chart',
            ]
        );

        echo CHtml::dropDownList(
            'avg_maintenance_cost',
            $_GET['avg_maintenance_cost'] ?? '',
            [
                '1' => '< 1000',
                '2' => '1000 - 10000',
                '3' => '50000 - 100000',
                '4' => '> 100000',
            ], [
                'prompt' => 'Search by Avg. Yearly Maintenance Cost',
                'class' => 'span3 input-large input-chart',
            ]
        );

        // Submit button
        $this->widget('bootstrap.widgets.TbButton', [
            'buttonType' => 'submit',
            'icon' => 'icon-filter customize-icon-label',
            'label' => 'Filter',
            'htmlOptions' => [
                'class' => 'btn-progrid-primary',
                'style' => 'margin-bottom: 10px;',
            ]               
        ]);

        echo CHtml::link(
            '<i class="icon-remove-circle customize-icon-label"></i> Reset filter',
            ['/machines/operationalCharts'],
            [
                'class' => 'btn btn-progrid-primary',
                'style' => 'margin-left: 5px; margin-bottom: 10px;',
                'icon' => 'remove-circle',
            ]);

        $this->endWidget();
    ?>
    </div>

    <div class="pull-right chart-counter"><b><?php echo $messageCounter;?></b></div>
    
    <?php $this->renderPartial('_chartsFooter', ['machinesForChart' => $machinesForChart]); ?>
