<?php
/* @var $this ProjectsController */
/* @var $model Projects */
/* @var $form CActiveForm */

Yii::app()->ytk->register('simplemde');
?>

<div class="form">

<?php $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'projects-form',
    // Please note: When you enable ajax validation, make sure the corresponding
    // controller action is handling ajax validation correctly.
    // There is a call to performAjaxValidation() commented in generated controller code.
    // See class documentation of CActiveForm for details on this.
    'enableAjaxValidation' => false,
	'htmlOptions' => ['data-excel-paste' => true],
));?>

<p class="note">Fields with <span class="required">*</span> are required.</p>

<?php echo $form->errorSummary($model); ?>

<?php if (UserIdentity::hasRole(['programmanager','leanmanager','sustainabilitymanager'])): ?>

	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($model, 'plant_id'); ?>
			<?php 
				$plantList = [];
				$plantList['Plants'] = Plants::filterColumn('all', 'name', [Plants::plant]);
				if (UserIdentity::hasRole('supplychainmanager'))
					$plantList['Supply Chain'] = Plants::filterColumn('all', 'name', [Plants::scregion]);
				// $plantList['Division'] = Plants::filterColumn('all', 'name', [Plants::division]);
				// $plantList['Global Functions'] = Plants::filterColumn('all', 'name', [Plants::globalfunction]);
				echo $form->dropDownList($model, 'plant_id', $plantList, ['class' => 'span12', 'disabled' => false]); ?>
			<?php echo $form->error($model, 'plant_id'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'projects_types_id'); ?>
			<?php echo $form->dropDownList($model, 'projects_types_id', CHtml::listdata(ProjectsTypes::model()->findAll(), 'projects_types_id', 'name'), ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'projects_types_id'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'doi'); ?>
			<?php echo $form->dropDownList($model, 'doi', array(
					'0' => '0: no state',
					'1' => '1: Actions identified',
					'2' => '2: Potentials verified',
					'3' => '3: Measures initiated',
					'4' => '4: Implementation completed',
					'5' => '5: Full P&L Effect',
				), ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'doi'); ?>
		</div>		
	</div>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'name'); ?>
			<?php echo $form->textField($model, 'name', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'name'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($model, 'change_date'); ?>
			<?php echo $form->textField($model, 'change_date', ['placeholder' => 'YYYY-MM-DD', 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'change_date'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'start_date'); ?>
			<?php echo $form->textField($model, 'start_date', ['placeholder' => 'YYYY-MM-DD', 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'start_date'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'end_date'); ?>
			<?php echo $form->textField($model, 'end_date', ['placeholder' => 'YYYY-MM-DD', 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'end_date'); ?>
		</div>
	</div>

	<?php if (UserIdentity::hasRole('admin')): ?>
	<div class="row-fluid"> <?php echo UserIdentity::hasRole('admin') ? "" : "hidden"; ?>
		<div class="span4">
			<?php echo $form->labelEx($model, 'tmo_effective_date'); ?>
			<?php echo $form->textField($model, 'tmo_effective_date', ['placeholder' => 'YYYY-MM-DD', 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'tmo_effective_date'); ?>
		</div>
	</div>
	<?php endif; ?>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'desc_initial'); ?>
			<?php echo $form->textArea($model, 'desc_initial', ['rows' => 3, 'cols' => 50, 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'desc_initial'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'desc_approach'); ?>
			<?php echo $form->textArea($model, 'desc_approach', ['rows' => 3, 'cols' => 50, 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'desc_approach'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'desc_objectives'); ?>
			<?php echo $form->textArea($model, 'desc_objectives', ['rows' => 3, 'cols' => 50, 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'desc_objectives'); ?>
		</div>
	</div>


	<div class="row-fluid">
		<div class="span3">
			<?php echo $form->labelEx($model, 'cost_target'); ?>
			<?php echo $form->textField($model, 'cost_target', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'cost_target'); ?>
		</div>
		<div class="span3">
			<?php echo $form->labelEx($model, 'cost_actual'); ?>
			<?php echo $form->textField($model, 'cost_actual', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'cost_actual'); ?>
		</div>
		<div class="span3">
			<?php echo $form->labelEx($model, 'invest_planned'); ?>
			<?php echo $form->textField($model, 'invest_planned', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'invest_planned'); ?>
		</div>
		<div class="span3">
			<?php echo $form->labelEx($model, 'invest_realized'); ?>
			<?php echo $form->textField($model, 'invest_realized', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'invest_realized'); ?>
		</div>
	</div>


	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'data_url'); ?>
			<?php echo $form->textField($model, 'data_url', ['rows' => 1, 'cols' => 50, 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'data_url'); ?>
		</div>
	</div>

    <div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'notes'); ?>
			<?php echo $form->textArea($model, 'notes', ['rows' => 6, 'cols' => 50, 'class' => 'span8', 'style' => 'width: 700px; height: 300px;']); ?>
			<?php echo $form->error($model, 'notes'); ?>
		</div>
    </div>

<?php elseif (UserIdentity::hasRole(['projectmanager'])): // the user is a project manager. we largely reduce available edit fields?>

	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($model, 'plant_id'); ?>
			<?php 
				$plantList = [];
				if (UserIdentity::hasRole('supplychainmanager'))
					$plantList['Supply Chain'] = Plants::filterColumn('all', 'name', [Plants::scregion]);
				$plantList['Plants'] = Plants::filterColumn('all', 'name', [Plants::plant]);
				// $plantList['Division'] = Plants::filterColumn('all', 'name', [Plants::division]);
				// $plantList['Global Functions'] = Plants::filterColumn('all', 'name', [Plants::globalfunction]);
				echo $form->dropDownList($model, 'plant_id', $plantList, ['class' => 'span12', 'disabled' => true]); ?>
			<?php echo $form->error($model, 'plant_id'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'projects_types_id'); ?>
			<?php echo $form->dropDownList($model, 'projects_types_id', CHtml::listdata(ProjectsTypes::model()->findAll(), 'projects_types_id', 'name'), ['class' => 'span12', 'disabled' => true]); ?>
			<?php echo $form->error($model, 'projects_types_id'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'doi'); ?>
			<?php echo $form->dropDownList($model, 'doi', array(
					'0' => '0: no state',
					'1' => '1: Actions identified',
					'2' => '2: Potentials verified',
					'3' => '3: Measures initiated',
					'4' => '4: Implementation completed',
					'5' => '5: Full P&L Effect',
				), ['class' => 'span12', 'disabled' => true]); ?>
			<?php echo $form->error($model, 'doi'); ?>
		</div>		
	</div>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'name'); ?>
			<?php echo $form->textField($model, 'name', ['class' => 'span12', 'disabled' => false]); ?>
			<?php echo $form->error($model, 'name'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($model, 'change_date'); ?>
			<?php echo $form->textField($model, 'change_date', ['placeholder' => 'YYYY-MM-DD', 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'change_date'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'start_date'); ?>
			<?php echo $form->textField($model, 'start_date', ['placeholder' => 'YYYY-MM-DD', 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'start_date'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'end_date'); ?>
			<?php echo $form->textField($model, 'end_date', ['placeholder' => 'YYYY-MM-DD', 'class' => 'span12', 'disabled' => true]); ?>
			<?php echo $form->error($model, 'end_date'); ?>
		</div>
	</div>

	<?php if (UserIdentity::hasRole('admin')): ?>
	<div class="row-fluid"> <?php echo UserIdentity::hasRole('admin') ? "" : "hidden"; ?>
		<div class="span4">
			<?php echo $form->labelEx($model, 'tmo_effective_date'); ?>
			<?php echo $form->textField($model, 'tmo_effective_date', ['placeholder' => 'YYYY-MM-DD', 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'tmo_effective_date'); ?>
		</div>
	</div>
	<?php endif; ?>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'desc_initial'); ?>
			<?php echo $form->textArea($model, 'desc_initial', ['rows' => 3, 'cols' => 50, 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'desc_initial'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'desc_approach'); ?>
			<?php echo $form->textArea($model, 'desc_approach', ['rows' => 3, 'cols' => 50, 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'desc_approach'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'desc_objectives'); ?>
			<?php echo $form->textArea($model, 'desc_objectives', ['rows' => 3, 'cols' => 50, 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'desc_objectives'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span3">
			<?php echo $form->labelEx($model, 'cost_target'); ?>
			<?php echo $form->textField($model, 'cost_target', ['class' => 'span12', 'disabled' => true]); ?>
			<?php echo $form->error($model, 'cost_target'); ?>
		</div>
		<div class="span3">
			<?php echo $form->labelEx($model, 'cost_actual'); ?>
			<?php echo $form->textField($model, 'cost_actual', ['class' => 'span12', 'disabled' => true]); ?>
			<?php echo $form->error($model, 'cost_actual'); ?>
		</div>
		<div class="span3">
			<?php echo $form->labelEx($model, 'invest_planned'); ?>
			<?php echo $form->textField($model, 'invest_planned', ['class' => 'span12', 'disabled' => true]); ?>
			<?php echo $form->error($model, 'invest_planned'); ?>
		</div>
		<div class="span3">
			<?php echo $form->labelEx($model, 'invest_realized'); ?>
			<?php echo $form->textField($model, 'invest_realized', ['class' => 'span12', 'disabled' => true]); ?>
			<?php echo $form->error($model, 'invest_realized'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'data_url'); ?>
			<?php echo $form->textField($model, 'data_url', ['rows' => 1, 'cols' => 50, 'class' => 'span12']); ?>
			<?php echo $form->error($model, 'data_url'); ?>
		</div>
	</div>

    <div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'notes'); ?>
			<?php echo $form->textArea($model, 'notes', ['rows' => 6, 'cols' => 50, 'class' => 'span8', 'style' => 'width: 700px; height: 300px;']); ?>
			<?php echo $form->error($model, 'notes'); ?>
		</div>
    </div>

<?php endif; ?>

	<script>
		var settings = <?php echo Pmp::createMdeTemplate(); ?>;
		settings.element = document.getElementById("Projects_notes");
		var note_mde = new EasyMDE(settings);
		// edit the hights of the markdown edit field
		function resizeEdit(newsize)
		{ $(".CodeMirror").css("height", newsize); }
	</script>

	<?php
		// If the user is temporary, create a new button which redirects them to the create action after submit
		if (UserIdentity::hasRole("temporary")) {
			$this->widget('bootstrap.widgets.TbButton', array(
				'buttonType' => 'submit',
				'type' => 'primary',
				'label' => 'Create & New',
				// this adds the parameter-value pair ('workflow': 'new') to the form data transported in _POST
				'htmlOptions' => array(
					'name' => 'workflow',
					'value' => 'create',
				),
			));
	 	} else {
			$this->widget('bootstrap.widgets.TbButton', array(
				'buttonType' => 'submit',
				'type' => 'primary',
				'label' => $model->isNewRecord ? 'Create' : 'Save',
			));
		} 
	?>

<?php $this->endWidget();?>

</div><!-- form -->

<script>
	// this tiny script prevents multiple submissions of the same form (and 
	// thereby generation of multiple entries because of slow server response)
	let formSubmitted = false;
	document.getElementById("projects-form").addEventListener("submit", function(e) {
		if (formSubmitted) {
			e.preventDefault();
		} else {
			formSubmitted = true;
		}
	});
</script>