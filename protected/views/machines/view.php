<?php
/* @var $this MachinesController */
/* @var $model Machines */

$this->breadcrumbs = [
    'Machines' => ['index'],
    $model->machine_name,
];

$this->menu = array(
    array('label' => 'Create Machines', 'url' => ['create']),
    array('label' => 'List Machines', 'url' => ['index']),
    array('label' => 'Update Machine', 'url' => array('update', 'id' => $model->machine_id)),
    array('label' => 'Manage Machines', 'url' => ['admin']),
    array('label' => 'Machines Charts', 'url' => ['technicalCharts']),
);
?>

<div class="row-fluid">
	<div class="span8">       
        <h1><?php echo Pmp::getModelIconImg($this)." $model->machine_name"; ?></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', [
            'model' => 'Machines',
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttonSize' => 'small',
			'item' => $model,
            'url' => 'machines/view',
		]); ?>
	</div>
</div>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
    'data' => $model,
    'attributes' => array(
        'machine_id',
        'machine_name',
        array(
            'label' => 'Plant Name',
            'type' => 'raw',
            'value' => function ($data) {
                return CHtml::link($data->plant->name, array('/plants/view', 'id' => $data->plant->id));
            }
        ),
        'productionTechnology.activity_name',
        'productionTechnology.production_activity',
        'description:MD',
        'fabrication_year',
        'control_type',
        'windows_version',
        'is_dnc_connected:boolean',
        'cam_system',
        'original_capex:eur',
        'width',
        'length',
    )
)); ?>

<div class="row-fluid">
    <div class="span4">
        <h3>Yearly operational data for Machine</h3>
    </div>
    <div class="pull-right">
        <?php $this->widget('bootstrap.widgets.TbButton', [
            'label' => 'Add New Yearly Entry',
            'type' => 'primary',
            'url' => ['machineDetails/create', 'machineId' => $model->machine_id],
        ]); ?>
    </div>
</div>

<ul class="nav nav-tabs" style="margin-top:20px;">
    <?php foreach ($model->machineDetails as $key => $machineDetail) { ?>
        <?php if ($key === 0) { ?>
            <li class="active"><a data-toggle="tab" href="#<?php echo $machineDetail['year']; ?>"><?php echo $machineDetail['year']; ?></a></li>
        <?php } else { ?>
            <li><a data-toggle="tab" href="#<?php echo $machineDetail['year']; ?>"><?php echo $machineDetail['year']; ?></a></li>
        <?php } ?>
    <?php } ?>
</ul>

<div class="tab-content">
    <?php foreach ($model->machineDetails as $key => $machineDetail) { ?>
        <?php if ($key === 0) { ?>
            <div id="<?php echo $machineDetail['year']; ?>" class="tab-pane fade in active">
            <?php } else { ?>
                <div id="<?php echo $machineDetail['year']; ?>" class="tab-pane fade in">
                <?php } ?>
                <?php
                /** Cast to int and check that divider is different than zero so as to avoid "division by zero" warning */
                if ((int)($machineDetail['shifts_number'] * $machineDetail['hours_per_shift'] * $machineDetail['yearly_working_days']) !== 0) {
                    $averageUtilization = ($machineDetail['avg_yearly_use'] / ($machineDetail['shifts_number'] * $machineDetail['hours_per_shift'] * $machineDetail['yearly_working_days'])) * 100; 
                } else {
                    $averageUtilization = 0;
                } ?>
                <div class="btn pull-right">
                    <b>Operations:</b>
                    <!-- Edit button -->
                    <?php echo CHtml::link('<i class="icon-pencil"></i>', ["machineDetails/update", "machineDetailsId" => $machineDetail['machine_details_id']]); ?>
                    <!-- Delete button -->
                    <?php
                        echo CHtml::ajaxLink(
                            '<i class="icon-trash"></i>',
                            Yii::app()->createUrl('machineDetails/delete', ['id' => $machineDetail['machine_details_id']]),
                            [
                                'name' => 'delete',
                                'type' => 'POST',
                                'data' => '',
                                'beforeSend' => 'function () {                    
                                return (confirm("Are you sure you want to delete the entry for this year?")) ? true : false;
                                }',
                                    'success' => 'function () {
                                    $("#' . $machineDetail['year'] . '").remove(),
                                    location.reload()
                                }'
                        ]); 
                    ?>
                </div>
                <table class="detail-view table table-striped table-condensed">
                    <tbody>
                        <tr>
                            <th>Remaining Depreciation Time:</th>
                            <td><?php echo $machineDetail['remaining_depreciation_time']; ?></td>
                        </tr>
                        <tr>
                            <th>Remaining Booked Value:</th>
                            <td><?php echo (int)$machineDetail['remaining_booked_value'] . ' ' . Machines::model()::SYMBOL_CURRENCY_EURO; ?></td>
                        </tr>
                        <tr>
                            <th>Yearly Workorders:</th>
                            <td><?php echo $machineDetail['yearly_workorders']; ?></td>
                        </tr>
                        <tr>
                            <th>Batch Size Range:</th>
                            <td><?php echo $machineDetail['batch_size_range']; ?></td>
                        </tr>
                        <tr>
                            <th>Average Batch Size Range:</th>
                            <td><?php echo $machineDetail['average_batch_size']; ?></td>
                        </tr>
                        <tr>
                            <th>Shifts Number:</th>
                            <td><?php echo $machineDetail['shifts_number']; ?></td>
                        </tr>
                        <tr>
                            <th>Operators per shift:</th>
                            <td><?php echo floatval($machineDetail['operators_per_shift']); ?></td>
                        </tr>
                        <tr>
                            <th>Hours per shift:</th>
                            <td><?php echo floatval($machineDetail['hours_per_shift']); ?></td>
                        </tr>
                        <tr>
                            <th>Yearly Working Days:</th>
                            <td><?php echo $machineDetail['yearly_working_days']; ?></td>
                        </tr>
                        <tr>
                            <th>Average Yearly Use:</th>
                            <td><?php echo $machineDetail['avg_yearly_use']; ?></td>
                        </tr>
                        <tr>
                            <th>Maximum anual capacity:</th>
                            <td><?php echo ($machineDetail['shifts_number'] * $machineDetail['hours_per_shift'] * $machineDetail['yearly_working_days']); ?></td>
                        </tr>
                        <tr>
                            <th>Average utilization in percent:</th>
                            <td><?php echo (round($averageUtilization, 2)) . '%'; ?></td>
                        </tr>
                        <tr>
                            <th>Average Yearly Maintanence Cost:</th>
                            <td><?php echo $machineDetail['avg_yearly_maintenance_cost'] . ' ' . Machines::model()::SYMBOL_CURRENCY_EURO; ?></td>
                        </tr>
                    </tbody>
                </table>
                </div>
            <?php } ?>
            </div>

            <div class="row-fluid">
                <div class="span4">
                    <h3>IIoT Record(s)</h3>
                </div>
                <div class="pull-right">
                    <?php $this->widget('bootstrap.widgets.TbButton', [
                        'label' => 'Create IIoT Record',
                        'type' => 'primary',
                        'url' => ['machinesIiot/create', 'machine_id' => $model->machine_id],
                    ]); ?>
                </div>
            </div>

            <?php 
                $tabs = [];
                foreach ($model->iiot as $idx => $iiot) {
                    $tabs[] = [
                        'label' => "Record $idx",
                        'content' => $this->renderPartial('/machinesIiot/_viewlist', ['model' => $iiot], true),
                        'active' => $idx==0,
                    ];
                } 
                $this->widget('bootstrap.widgets.TbTabs', [
                    'type' => 'tabs',
                    'placement' => 'top',
                    'tabs' => $tabs
                ]);
                if (count($model->iiot) == 0)
                    echo CHtml::tag('p', [], 'No IIoT Records');
            ?>

            <div class="row-fluid">
                <div class="span4">
                    <h3>Tags</h3>
                </div>
                <div class="pull-right">
                    <?php $this->widget('bootstrap.widgets.TbButton', [
                        'label' => 'add Tag',
                        'type' => 'primary',
                        'url' => ['machinesTags/create', 'machine_id' => $model->machine_id],
                    ]);?>
                </div>
            </div>

            <?php $this->widget('bootstrap.widgets.TbGridView', [
                'dataProvider' => new CActiveDataProvider('MachinesTags', ['criteria' => ['condition' => "machines_id=$model->machine_id"]]),
                'columns' => [
                    'machines_tags_id',
                    'key',
                    'value',
                    [
                        'class' => 'bootstrap.widgets.TbButtonColumn',
                        'viewButtonUrl' => 'Yii::app()->createUrl("/MachinesTags/view", array("id" => $data->machines_tags_id))',
                        'deleteButtonUrl' => 'Yii::app()->createUrl("/MachinesTags/delete", array("id" => $data->machines_tags_id))',
                        'updateButtonUrl' => 'Yii::app()->createUrl("/MachinesTags/update", array("id" => $data->machines_tags_id))',
                    ],
                ],
            ]); ?>