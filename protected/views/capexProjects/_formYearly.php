<?php
/* @var $this CapexProjectsController */
/* @var $model CapexProjects */
/* @var $capexBudgetModel CapexBudget */
/* @var $form CActiveForm */
?>
<div class="form">
    <?php $form = $this->beginWidget('CActiveForm', array(
    'id' => 'capex-yearly-form',
    'enableAjaxValidation' => false,
));?>
	<p class="note">Fields with <span class="required">*</span> are required.</p>
    <p class="note">The CAPEX Internal ID is composed as follows: Plant(First three letters of plant name) - Year - Consecutive no. of projects. (i.e.: AHA-2021-01)</p>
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
        <div class="span4">
            <?php echo $form->labelEx($model, 'eapproval_number'); ?>
            <?php echo $form->numberField($model, 'eapproval_number', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'eapproval_number'); ?>
        </div>
        <div class="span4">
            <?php echo $form->labelEx($model, 'project_volume'); ?>
            <?php echo $form->numberField($model, 'project_volume', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'project_volume'); ?>
        </div>
        <div class="span4">
            <?php echo $form->labelEx($model, 'area'); ?>
            <?php echo $form->textField($model, 'area', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'area'); ?>
        </div>
	</div>
    <div class="row-fluid">
        <div class="span6">
            <?php echo $form->labelEx($model, 'priority'); ?>
            <?php echo $form->textField($model, 'priority', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'priority'); ?>
        </div>
        <div class="span6">
            <?php echo $form->labelEx($model, 'cost_center'); ?>
            <?php echo $form->numberField($model, 'cost_center', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'cost_center'); ?>
        </div>
	</div>
    <div class="row-fluid">
        <div class="span12">
            <?php echo $form->labelEx($model, 'comment'); ?>
            <?php echo $form->textArea($model, 'comment', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'comment'); ?>
        </div>
	</div>
    <div class="row-fluid">
        <div class="span12">
            <?php echo $form->labelEx($model, 'project_description'); ?>
            <?php echo $form->textField($model, 'project_description', ['class' => 'span12']); ?>
            <?php echo $form->error($model, 'project_description'); ?>
        </div>
	</div><br/>
    <div class="row-fluid"><h4>Five Year Estimation <span class="required">*</span></h4></div>
    <span class="label-helper">Total estimated project volume for each year.</span>
    <div class="row-fluid five-year-estimate">
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <div class="span2">
                <?php echo $form->labelEx($capexBudgetModel, 'estimated' . ' ' . (date("Y") + $i) . ' ' . '<span class="required">*</span>'); ?>
                <?php echo $form->numberField($capexBudgetModel, 'estimated[' . $i . ']', ['class' => 'span12']); ?>
                <?php echo $form->error($capexBudgetModel, 'estimated'); ?>
            </div>
            <?php echo $form->hiddenField($capexBudgetModel, 'year[' . $i . ']', array('value' => (date("Y") + $i))); ?>
        <?php endfor;?>
    </div>
    <div class="technical-documentation">
        <div class="row-fluid">
            <div class="span12">
                <h4>Add technical documentation</h4>
                <span class="label-helper">Use this field to enter links for technical documentation available. You can add more than one link by pressing the + button.</span>
                    <?php echo $form->labelEx($model, 'documentation_url'); ?>
                    <?php echo $form->textField($model, 'documentation_url[1]', ['class' => 'span12']); ?>
                    <?php echo $form->error($model, 'documentation_url'); ?>
                <button id="add-technical-docs" class="btn"><i class="icon-plus"></i></button>
            </div>
        </div>
    </div>
    <?php
        $this->widget('bootstrap.widgets.TbButton', array(
            'buttonType' => 'submit',
            'type' => 'primary',
            'label' => $model->isNewRecord ? 'Create' : 'Save',
        ));
    ?>
    <?php $this->endWidget();?>
</div><!-- form -->

<script src="js/capexProjects/technicalDocumentation.js"></script>
