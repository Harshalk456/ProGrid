<?php
/* @var $this MachinesController */
/* @var $model Machines */
/* @var $form CActiveForm */
?>
<h4>Please add only machines that have a value > 50.000 <?php echo Machines::model()::SYMBOL_CURRENCY_EURO; ?>, excluding logistic equipment (cranes, shelves, forklifts etc.).</h4>

<div class="form">
    <?php $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
        'id' => 'machines-edit-form',
        'enableAjaxValidation' => false,
    )); ?>

    <p class="note">Fields with <span class="required">*</span> are required.</p><br />

    <h4>General Machine Information</h4>
    <?php echo $form->errorSummary($model);?>

    <div class="row-fluid">
        <div class="span4">
            <?php echo $form->labelEx($model, 'plant_id'); ?>
            <?php echo $form->error($model, 'plant_id'); ?>
            <?php echo $form->dropDownList(
                $model,
                'plant_id',
                CHtml::listdata(Plants::model()->active()->findAll(['order' => 'name ASC']), 'id', 'name'),
                array(
                    'class' => 'span12 input-large'
                )
            ); ?>
            <span class="label-helper">Location of the machine</span>
        </div>
        <div class="span8">
            <?php echo $form->labelEx($model, 'machine_name'); ?>
            <?php echo $form->error($model, 'machine_name'); ?>
            <?php echo $form->textField($model, 'machine_name', ['class' => 'span12 input-xxlarge']); ?>
            <span class="label-helper">Enter the supplier name + brand name for the machine</span>
        </div>
    </div>
    <div class="row-fluid">
        <div class="span4">
            <?php echo $form->labelEx($model, 'fabrication_year'); ?>
            <?php echo $form->error($model, 'fabrication_year'); ?>
            <?php echo $form->textField($model, 'fabrication_year', ['class' => 'span12 input-large']); ?>
        </div>
        <div class="span8">
            <?php echo $form->labelEx($model, 'production_technology_id'); ?>
            <?php echo $form->error($model, 'production_technology_id'); ?>
            <?php echo $form->dropDownList(
                $model,
                'production_technology_id',
                CHtml::listdata(
                    ProductionTechnologies::model()->findAll(['order' => 'production_activity ASC, activity_name ASC']),
                    'production_technology_id',
                    'activity_name',
                    'production_activity'
                ),
                array(
                    'class' => 'span12 input-xxlarge'
                )
            ); ?>
        </div>
    </div>
    <div class="row-fluid">
        <?php if ($model->isNewRecord) { ?>
            <div class="span4">
                <?php echo $form->labelEx($machineDetailsModel, 'year'); ?>
                <?php echo $form->error($machineDetailsModel, 'year', [], true, true); ?>
                <?php echo $form->textField($machineDetailsModel, 'year', ['class' => 'span12 input-large']); ?>
                <span class="label-helper">The year for which you are entering the data.</span>
            </div>
        <?php } ?>
        <?php if ($model->isNewRecord) { ?>
            <div class="span8">
            <?php } else { ?>
                <div class="span12">
                <?php } ?>
                <?php echo $form->labelEx($model, 'description'); ?>
                <?php echo $form->error($model, 'description'); ?>
                <?php echo $form->textField(
                    $model,
                    'description',
                    array(
                        'value' => $model->isNewRecord ? '' : $model->description,
                        'class' => 'span12',
                    )
                ); ?>
                <span class="label-helper">Spindle Speed (rpm)/ Turning: Bench length, diameter through hole, turning diameter over bench/ Milling: Number of axes, axis dimension, table dimension, number of tools, number of pallets.</span>
                </div>
            </div><br />

            <h4>Technical Information</h4>
            <div class="row-fluid">
                <div class="span4">
                    <?php echo $form->error($model, 'control_type'); ?>
                    <?php echo Pmp::createTypeahead($form, $model, 'control_type', ['class' => 'span12 input-large']); ?>
                    <span class="label-helper">If none, enter N/A (e.g. Heidenhain, Siemens, MAZATROL)</span>
                </div>
                <div class="span4">
                    <?php echo $form->error($model, 'windows_version'); ?>
                    <?php echo Pmp::createTypeahead($form, $model, 'windows_version', ['class' => 'span12 input-large']); ?>
                    <span class="label-helper">If none, enter N/A (e.g Windows, Linux etc.)</span>
                </div>
                <div class="span4">
                    <?php echo $form->labelEx($model, 'is_dnc_connected'); ?>
                    <?php echo $form->error($model, 'is_dnc_connected'); ?>
                    <?php echo $form->dropDownList(
                        $model,
                        'is_dnc_connected',
                        ['1' => 'Yes', '0' => 'No'],
                        ['class' => 'span12'],
                    );
                    ?>
                    <span class="label-helper">Distributive Numerical Control</span>
                </div>
            </div>
            <div class="row-fluid clearfix">
                <div class="span4">
                    <?php echo $form->labelEx($model, 'original_capex'); ?>
                    <?php echo $form->error($model, 'original_capex'); ?>
                    <?php echo $form->textField($model, 'original_capex', array(
                        'class' => 'span12 input-large',
                        'value' => $model->isNewRecord ? '' : $model->original_capex,
                    )); ?>
                    <span class="label-helper">If original values are not known, enter actual costs for similar machine today (estimated budget price)</span>
                </div>
                <div class="span4">
                    <?php echo $form->labelEx($model, 'width'); ?>
                    <?php echo $form->error($model, 'width'); ?>
                    <?php echo $form->textField($model, 'width', array(
                        'class' => 'span12 input-large',
                        'value' => $model->isNewRecord ? '' : $model->width,
                    )); ?>
                    <span class="label-helper">Rough outside dimension of the machine expressed in millimeters, incl. operator and maintenance.</span>
                </div>
                <div class="span4">
                    <?php echo $form->labelEx($model, 'length'); ?>
                    <?php echo $form->error($model, 'length'); ?>
                    <?php echo $form->textField($model, 'length', array(
                        'class' => 'span12 input-large',
                        'value' => $model->isNewRecord ? '' : $model->length,
                    )); ?>
                    <span class="label-helper">Rough outside dimension of the machine expressed in millimeters, incl. operator and maintenance.</span>
                </div>
            </div>
            <div class="row-fluid">
                <div class="span4">
                    <?php echo $form->labelEx($model, 'cam_system'); ?>
                    <?php echo $form->error($model, 'cam_system'); ?>
                    <?php echo $form->textField($model, 'cam_system', ['class' => 'span12 input-large']); ?>
                    <span class="label-helper">Computer Aided Manufacturing, transfer of CAD to NC program</span>
                </div>
            </div><br />

            <?php if ($model->isNewRecord) {
                $this->renderPartial('_createOperationalForm', array('form' => $form, 'machineDetailsModel' => $machineDetailsModel));
            } ?>

            <div class="row-fluid">
                <?php
                // If the user is temporary, create a new button which redirects them to the create action after submit
                if (UserIdentity::hasRole("temporary")) {
                    // this adds the parameter-value pair ('workflow': 'create') to the form data transported in _POST
                    echo CHtml::hiddenField('workflow', 'create');

                    $this->widget('bootstrap.widgets.TbButton', array(
                        'buttonType' => 'submit',
                        'type' => 'primary',
                        'label' => 'Create & New',
                    ));
                } else {
                    $this->widget('bootstrap.widgets.TbButton', array(
                        'buttonType' => 'submit',
                        'type' => 'primary',
                        'label' => $model->isNewRecord ? 'Create' : 'Save',
                    ));
                }
                ?>
            </div>

            <?php $this->endWidget(); ?>

    </div><!-- form -->