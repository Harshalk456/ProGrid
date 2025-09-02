<?php
/* @var $this MachineDetailsController */
/* @var $model MachineDetails */

//Allow only logged in users to see the breadcrumbs and menu
if (!Yii::app()->user->isGuest) {
    $this->breadcrumbs = array(
        'Machines' => ['machines/index'],
        $machinesModel->machine_name => array('machines/view', 'id' => $machinesModel->machine_id),
        'Add Yearly Entry',
    );

    $this->menu = array(
        array('label' => 'Create Machines', 'url' => ['machines/create']),
        array('label' => 'List Machines', 'url' => ['machines/index']),
        array('label' => 'Manage Machines', 'url' => ['machines/admin']),
        array('label' => 'Machines Charts', 'url' => ['machines/technicalCharts']),
    );
}
?>

<h1>Update Yearly Entry</h1>
<h2><?php echo $machinesModel->machine_name . ' - Year ' . $model->year; ?></h2>
<div class="form">
    <?php $form = $this->beginWidget('CActiveForm', array(
        'id' => 'machines-details-update-form',
        'enableAjaxValidation' => false,
    ));
    ?>
    <?php echo $form->errorSummary($model); ?>

    <div>
        <div class="row-fluid">
            <div class="span4">
                <?php echo $form->labelEx($model, 'year'); ?>
                <?php echo $form->error($model, 'year'); ?>
                <?php echo $form->textField($model, 'year', ['class' => 'span12 input-large']); ?>
                <span class="label-helper">The year for which you are entering the data.</span>
            </div>
            <div class="span4">
                <?php echo $form->labelEx($model, 'remaining_depreciation_time'); ?>
                <?php echo $form->error($model, 'remaining_depreciation_time'); ?>
                <?php echo $form->textField($model, 'remaining_depreciation_time', ['class' => 'span12 input-large']); ?>
                <span class="label-helper">Value expressed in years. If machine is fully depreciated, enter 0.</span>
            </div>
            <div class="span4">
                <?php echo $form->labelEx($model, 'remaining_booked_value'); ?>
                <?php echo $form->error($model, 'remaining_booked_value'); ?>
                <?php echo $form->textField($model, 'remaining_booked_value', ['class' => 'span12 input-large']); ?>
                <span class="label-helper">If machine is fully depreciated, enter 0</span>
            </div>
        </div>
        <div class="row-fluid clearfix">
            <div class="span4">
                <?php echo $form->labelEx($model, 'yearly_working_days'); ?>
                <?php echo $form->error($model, 'yearly_working_days'); ?>
                <?php echo $form->textField($model, 'yearly_working_days', ['class' => 'span12 input-large']); ?>
            </div>
            <div class="span4">
                <?php echo $form->labelEx($model, 'yearly_workorders'); ?>
                <?php echo $form->error($model, 'yearly_workorders'); ?>
                <?php echo $form->textField($model, 'yearly_workorders', ['class' => 'span12 input-large']); ?>
                <span class="label-helper">Rough estimation of quantity of job orders/year</span>
            </div>
            <div class="span4">
                <?php echo $form->labelEx($model, 'batch_size_range'); ?>
                <?php echo $form->error($model, 'batch_size_range'); ?>
                <?php echo $form->textField($model, 'batch_size_range', ['class' => 'span12 input-large']); ?>
                <span class="label-helper">Enter range in the following from: 10-50</span>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span4">
                <?php echo $form->labelEx($model, 'average_batch_size'); ?>
                <?php echo $form->error($model, 'average_batch_size'); ?>
                <?php echo $form->dropDownList(
                    $model,
                    'average_batch_size',
                    array(
                        '1-10' => '1 - 10',
                        '10-50' => '10 - 50',
                        '50-100'  => '50 - 100',
                        '100-1000' => '100 - 1000',
                    ),
                    array(
                        'class' => 'span12 input-large',
                    ),
                ); ?>
            </div>
            <div class="span4">
                <?php echo $form->labelEx($model, 'shifts_number'); ?>
                <?php echo $form->error($model, 'shifts_number'); ?>
                <?php echo $form->dropDownList(
                    $model,
                    'shifts_number',
                    array(
                        '1' => 1,
                        '1.5' => 1.5,
                        '2' => 2,
                        '2.5' => 2.5,
                        '3' => 3,
                    ),
                    array(
                        'class' => 'span12 input-large',
                    ),
                ); ?>
                <span class="label-helper">Enter value incl. operator and maintenance</span>
            </div>
            <div class="span4">
                <?php echo $form->labelEx($model, 'operators_per_shift'); ?>
                <?php echo $form->error($model, 'operators_per_shift'); ?>
                <?php echo $form->textField($model, 'operators_per_shift', ['class' => 'span12 input-large']); ?>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span4">
                <?php echo $form->labelEx($model, 'hours_per_shift'); ?>
                <?php echo $form->error($model, 'hours_per_shift'); ?>
                <?php echo $form->textField($model, 'hours_per_shift', ['class' => 'span12 input-large']); ?>
            </div>
            <div class="span4">
                <?php echo $form->labelEx($model, 'avg_yearly_use'); ?>
                <?php echo $form->error($model, 'avg_yearly_use'); ?>
                <?php echo $form->textField($model, 'avg_yearly_use', ['class' => 'span12 input-large']); ?>
                <span class="label-helper">Enter only net productive hours</span>
            </div>
            <div class="span4">
                <?php echo $form->labelEx($model, 'avg_yearly_maintenance_cost'); ?>
                <?php echo $form->error($model, 'avg_yearly_maintenance_cost'); ?>
                <?php echo $form->textField($model, 'avg_yearly_maintenance_cost', ['class' => 'span12 input-large']); ?>
                <span class="label-helper">Rough estimation in <?php echo Machines::model()::SYMBOL_CURRENCY_EURO; ?></span>
            </div>
        </div>
    </div>

    <?php
    $this->widget('bootstrap.widgets.TbButton', [
        'buttonType' => 'submit',
        'type' => 'primary',
        'label' => 'Add',
    ]);
    ?>

    <?php $this->endWidget(); ?>
</div>