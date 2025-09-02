<?php $this->renderPartial('_chartsHeader', ['machinesService' => $machinesService]); ?>

<?php $messageCounter = count($machinesForChart) > 0 ? 'Your are viewing ' . count($machinesForChart) . ' results' : ''; ?>

<p><b>Filters:</b></p>
<div class="row-fluid">
    <?php $form = $this->beginWidget('CActiveForm', ['method' => 'GET', 'action' => ['machines/technicalCharts']]);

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
                'class' => 'span3 input-large input-chart',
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
                'class' => 'span3 input-large input-chart',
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

        echo '</div><div class="row-fluid">';
        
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

        echo CHtml::dropDownList(
            'controlType',
            $_GET['controlType'] ?? '',
            CHtml::listdata(
                Machines::model()->findAll(
                    [
                        'select' => 'control_type',
                        'distinct' => true,
                        'order' => 'control_type ASC',
                    ]
                ),
                'control_type',
                'control_type'
            ), [
                'prompt' => 'Control type',
                'class' => 'span2 input-large input-chart',
            ]
        );

        echo CHtml::dropDownList(
            'camSystem',
            $_GET['camSystem'] ?? '',
            CHtml::listdata(
                Machines::model()->findAll(
                    [
                        'select' => 'cam_system',
                        'distinct' => true,
                        'order' => 'cam_system ASC',
                    ]
                ),
                'cam_system',
                'cam_system'
            ), [
                'prompt' => 'Cam system',
                'class' => 'span2 input-large input-chart',
            ]
        );

        echo CHtml::dropDownList(
            'windowsVer',
            $_GET['windowsVer'] ?? '',
            CHtml::listdata(
                Machines::model()->findAll(
                    [
                        'select' => 'windows_version',
                        'distinct' => true,
                        'order' => 'windows_version ASC',
                    ]
                ),
                'windows_version',
                'windows_version'
            ), [
                'prompt' => 'Windows Version',
                'class' => 'span3 input-large input-chart',
            ]
        );

        // Is cost Configured Filter
        echo CHtml::dropDownList(
            'dncConnected',
            $_GET['dncConnected'] ?? '',
            [
                '0' => 'No',
                '1' => 'Yes',
            ], [
                'prompt' => 'Is DNC connected?',
                'class' => 'span3 input-large input-chart',
            ]
        );

        echo '</div><div class="row-fluid">';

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
            ['/machines/technicalCharts'],
            [
                'class' => 'btn btn-progrid-primary',
                'style' => 'margin-left: 5px; margin-bottom: 10px;',
                'icon' => 'remove-circle',
            ]);

        echo '</div>';

        $this->endWidget();
    ?>
</div>

<div class="pull-right chart-counter"><b><?php echo $messageCounter;?></b></div>

<?php $this->renderPartial('_chartsFooter', ['machinesForChart' => $machinesForChart]); ?>
