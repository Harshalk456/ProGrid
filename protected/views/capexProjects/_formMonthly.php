<?php
/* @var $this CapexProjectsController */
/* @var $model CapexProjects */
/* @var $capexBudgetModel CapexBudget */
/* @var $form CActiveForm */
?>
<div class="form">
    <?php $form = $this->beginWidget('CActiveForm', array(
        'id' => 'capex-monthly-form',
        'enableAjaxValidation' => false,
    )); ?>
    <p class="note">Fields marked with <span class="required">*</span> are required.</p><br/>

    <?php echo $form->errorSummary(array($model, $capexBudgetModel)); ?>
    <div class="row-fluid">
        <div class="span3">
            <?php echo $form->labelEx($model, 'plant_id'); ?>
            <?php echo $form->dropDownList($model, 'plant_id', CHtml::listdata(Plants::model()->active()->findAll(['order' => 'name ASC']), 'id', 'name'), ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'plant_id'); ?>
        </div>
        <div class="span3">
            <?php echo $form->labelEx($model, 'project_internal_id'); ?>
            <?php echo $form->textField($model, 'project_internal_id', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'project_internal_id'); ?>
        </div>
        <div class="span3">
            <?php echo $form->labelEx($model, 'status'); ?>
            <?php echo $form->dropDownList($model, 'status', CapexProjectsService::CAPEX_PROJECT_STATUS, ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'status'); ?>
        </div>
        <div class="span3">
            <?php echo $form->labelEx($model, 'category'); ?>
			<?php echo $form->dropDownList($model, 'category', CapexProjectsService::CAPEX_PROJECT_CATEGORY, ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'category'); ?>
        </div>
	</div>
    <div class="row-fluid">
        <div class="span3">
            <?php echo $form->labelEx($model, 'eapproval_number'); ?>
            <?php echo $form->numberField($model, 'eapproval_number', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'eapproval_number'); ?>
        </div>
        <div class="span3">
            <?php echo $form->labelEx($model, 'project_volume'); ?>
            <?php echo $form->numberField($model, 'project_volume', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'project_volume'); ?>
        </div>
        <div class="span3">
            <?php echo $form->labelEx($model, 'area'); ?>
            <?php echo $form->textField($model, 'area', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'area'); ?>
        </div>
        <div class="span3">
            <?php echo $form->labelEx($model, 'priority'); ?>
            <?php echo $form->textField($model, 'priority', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'priority'); ?>
        </div>       
	</div>
    <div class="row-fluid">
        <div class="span3">
            <?php echo $form->labelEx($model, 'cost_center'); ?>
            <?php echo $form->numberField($model, 'cost_center', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'cost_center'); ?>
        </div>
        <div class="span9">
            <?php echo $form->labelEx($model, 'project_description'); ?>
            <?php echo $form->textField($model, 'project_description', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'project_description'); ?>
        </div>
	</div>
    <div class="row-fluid">
        <div class="span12">
            <?php echo $form->labelEx($model, 'comment'); ?>
            <?php echo $form->textArea($model, 'comment', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'comment'); ?>
        </div>
    </div><br/>

    <h4>Budget values</h4>
    <div class="row-fluid">
    <div class="span4">
            <?php echo $form->labelEx($capexBudgetModel, 'year'); ?>
            <?php echo $form->textField($capexBudgetModel, 'year', array(
                'class' => 'span12',
                'value' => date('Y'),
            )); ?>
            <?php echo $form->error($capexBudgetModel, 'year'); ?>
        </div>
        <div class="span4">
            <?php echo $form->labelEx($capexBudgetModel, 'month'); ?>
            <?php echo $form->dropDownList($capexBudgetModel, 'month', CHtml::encodeArray(Yii::app()->locale->getMonthNames()), array(
                    'class' => 'span12',
                    'options' => array(
                            date('n') => array('selected' => true)
                        )),
                ); ?>
            <?php echo $form->error($capexBudgetModel, 'month'); ?>
        </div>
        <div class="span4">
            <?php echo $form->labelEx($capexBudgetModel, 'estimated'); ?>
            <?php echo $form->textField($capexBudgetModel, 'estimated', ['class' => 'span12']); ?>
            <?php echo $form->error($capexBudgetModel, 'estimated'); ?>
            <span class="label-helper">Total estimated project volume of the actual year.</span>
        </div>
    </div>
    <div class="row-fluid">
        <div class="span4">
            <?php echo $form->labelEx($capexBudgetModel, 'actual'); ?>
            <?php echo $form->textField($capexBudgetModel, 'actual', ['class' => 'span12']); ?>
            <?php echo $form->error($capexBudgetModel, 'actual'); ?>
            <span class="label-helper">Actual YTD figure.</span>
        </div>
        <div class="span4">
            <?php echo $form->labelEx($capexBudgetModel, 'committed'); ?>
            <?php echo $form->textField($capexBudgetModel, 'committed', ['class' => 'span12']); ?>
            <?php echo $form->error($capexBudgetModel, 'committed'); ?>
            <span class="label-helper">Placed orders for the project that will become actual by the end of the year.</span>
        </div>
        <div class="span4">
            <?php echo $form->labelEx($capexBudgetModel, 'budgeted'); ?>
            <?php echo $form->textField($capexBudgetModel, 'budgeted', ['class' => 'span12']); ?>
            <?php echo $form->error($capexBudgetModel, 'budgeted'); ?>
            <span class="label-helper">Unchangeable after finalization.</span>
        </div>
    </div><br/>
    <?php
        $this->widget('bootstrap.widgets.TbButton', array(
            'buttonType' => 'submit',
            'type' => 'primary',
            'label' => $model->isNewRecord ? 'Create' : 'Save',
        ));
    ?>
        <?php $this->endWidget();?>
</div><!-- form -->
