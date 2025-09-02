<?php
/* @var $this CapexProjectsController */
/* @var $model CapexProjects */
/* @var $form CActiveForm */
?>
<div class="form">
    <?php 
        $form = $this->beginWidget('CActiveForm', array(
            'id' => 'capex-update-form',
            'enableAjaxValidation' => false,
        )); ?>
	<p class="note">Fields with <span class="required">*</span> are required.</p>
	<?php echo $form->errorSummary($model); ?>
    <fieldset 
        <?php echo (
            $model->approval_status === CapexProjectsService::CAPEX_STATUS_CANCELLED || 
            $model->approval_status === CapexProjectsService::CAPEX_STATUS_FINISHED) ? 'disabled="disabled"' : '' ?>>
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
        <?php echo $form->labelEx($model, 'project_description'); ?>
        <?php echo $form->textField($model, 'project_description', ['class' => 'span12']); ?>
        <?php echo $form->error($model, 'project_description'); ?>
	</div>
    <div class="row-fluid technical-documentation">
        <h4>Technical documentation</h4>
        <span class="label-helper">Use this field to enter links for technical documentation available. You can add more than one link by pressing the + button.</span>
        <?php $counter = 1; ?>
        <?php echo $form->labelEx($model, 'documentation_url'); ?>
        <?php foreach ($documentationUrls as $documentationUrl): ?>
            <?php echo $form->textField($model, 'documentation_url[' . $counter.']', array(
                    'value' => $documentationUrl,
                    'class' => 'span12'
                    )
                ); ?>
            <?php echo $form->error($model, 'documentation_url'); ?>
            <?php $counter++;?>
            <?php endforeach;?>
        <button id="add-technical-docs" class="btn"><i class="icon-plus"></i></button>
    </div>
    <div class="row-fluid"><h4>Budget Entries for Project</h4></div>    
    <ul class="nav nav-tabs">
        <?php foreach ($budgetEntries as $key => $budgetEntry): ?>
            <li><a href="#<?php echo $key; ?>" data-toggle="tab"><?php echo $key; ?></a></li>
        <?php endforeach;?>
    </ul>
    <div class="tab-content">
        <?php $budgetEntriesCounter = 0; ?>
        <?php foreach ($budgetEntries as $key => $budgetEntry): ?>
            <?php $isActive = ($budgetEntriesCounter === 0) ? 'active' : '' ;?>
            <div class="tab-pane <?php echo $isActive; ?>" id="<?php echo $key; ?>">
                <?php foreach ($budgetEntry as $entryKey => $entry): ?>
                <?php echo $form->hiddenField(CapexBudgets::model(), '[' . $key .'][' . $entryKey .']capex_budget_id', array('value' => $entry['capex_budget_id'])); ?>
                <div class="row-fluid">
                    <div class="span4">
                        <?php echo $form->labelEx(CapexBudgets::model(), 'month'); ?>
                        <?php echo $form->textField(CapexBudgets::model(), '[' . $key .'][' . $entryKey .']month', array(
                            'class' => 'span12',
                            'value' => $entry['month'],
                            )); ?>
                        <?php echo $form->error(CapexBudgets::model(), 'month'); ?>
                    </div>
                    <div class="span4">
                        <?php echo $form->labelEx(CapexBudgets::model(), 'year'); ?>
                        <?php echo $form->textField(CapexBudgets::model(), '[' . $key .'][' . $entryKey .']year', array(
                                'class' => 'span12',
                                'value' => $entry['year'],
                            )); ?>
                        <?php echo $form->error(CapexBudgets::model(), 'year'); ?>
                    </div>
                    <div class="span4">
                        <?php echo $form->labelEx(CapexBudgets::model(), 'estimated'); ?>
                        <?php echo $form->textField(CapexBudgets::model(), '[' . $key .'][' . $entryKey .']estimated', array(
                                'class' => 'span12',
                                'value' => $entry['estimated'],
                            )); ?>
                        <?php echo $form->error(CapexBudgets::model(), 'estimated'); ?>
                    </div>
                </div>
                <div class="row-fluid">
                    <div class="span4">
                        <?php echo $form->labelEx(CapexBudgets::model(), 'actual'); ?>
                        <?php echo $form->textField(CapexBudgets::model(), '[' . $key .'][' . $entryKey .']actual', array(
                                'class' => 'span12',
                                'value' => $entry['actual'],
                            )); ?>
                        <?php echo $form->error(CapexBudgets::model(), 'actual'); ?>
                    </div>
                    <div class="span4">
                        <?php echo $form->labelEx(CapexBudgets::model(), 'committed'); ?>
                        <?php echo $form->textField(CapexBudgets::model(), '[' . $key .'][' . $entryKey .']committed', array(
                                'class' => 'span12',
                                'value' => $entry['actual'],
                            )); ?>
                        <?php echo $form->error(CapexBudgets::model(), 'committed'); ?>
                    </div>
                    <div class="span4">
                        <?php echo $form->labelEx(CapexBudgets::model(), 'budgeted'); ?>
                        <?php echo $form->textField(CapexBudgets::model(), '[' . $key .'][' . $entryKey .']budgeted', array(
                                'class' => 'span12',
                                'value' => $entry['budgeted'],
                            )); ?>
                        <?php echo $form->error(CapexBudgets::model(), 'budgeted'); ?>
                    </div>
                </div><br/>
                <?php endforeach;?>
            </div>
        <?php $budgetEntriesCounter++; ?>
        <?php endforeach;?>
    </div>
   
    <?php
        $this->widget('bootstrap.widgets.TbButton', array(
            'buttonType' => 'submit',
            'type' => 'primary',
            'label' => $model->isNewRecord ? 'Create' : 'Save',
        ));
    ?>
      </fieldset>
    <?php $this->endWidget();?>

</div><!-- form -->
<script src="js/capexProjects/technicalDocumentation.js"></script>
