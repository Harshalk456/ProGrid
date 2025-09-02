<h4>Operational Information</h4>
    <div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'remaining_depreciation_time'); ?>
			<?php echo $form->error($machineDetailsModel, 'remaining_depreciation_time'); ?>
			<?php echo $form->textField($machineDetailsModel, 'remaining_depreciation_time', ['class' => 'span12 input-large']); ?>
			<span class="label-helper">Value expressed in years. If machine is fully depreciated, enter 0.</span>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'remaining_booked_value'); ?>
			<?php echo $form->error($machineDetailsModel, 'remaining_booked_value'); ?>
			<?php echo $form->textField($machineDetailsModel, 'remaining_booked_value', ['class' => 'span12 input-large']); ?>
			<span class="label-helper">If machine is fully depreciated, enter 0</span>
		</div>
        <div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'yearly_working_days'); ?>
			<?php echo $form->error($machineDetailsModel, 'yearly_working_days'); ?>
			<?php echo $form->textField($machineDetailsModel, 'yearly_working_days', ['class' => 'span12 input-large']); ?>
		</div>
	</div>
	<div class="row-fluid clearfix">
		<div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'yearly_workorders'); ?>
			<?php echo $form->error($machineDetailsModel, 'yearly_workorders'); ?>
			<?php echo $form->textField($machineDetailsModel, 'yearly_workorders', ['class' => 'span12 input-large']); ?>
			<span class="label-helper">Rough estimation of quantity of job orders/year</span>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'batch_size_range'); ?>
			<?php echo $form->error($machineDetailsModel, 'batch_size_range'); ?>
			<?php echo $form->textField($machineDetailsModel, 'batch_size_range', ['class' => 'span12 input-large']); ?>
			<span class="label-helper">Enter range in the following from: 10-50</span>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'average_batch_size'); ?>
			<?php echo $form->error($machineDetailsModel, 'average_batch_size'); ?>
			<?php echo $form->dropDownList(
				$machineDetailsModel,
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
			);?>
		</div>
	</div>
	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'shifts_number'); ?>
			<?php echo $form->error($machineDetailsModel, 'shifts_number'); ?>
			<?php echo $form->dropDownList(
				$machineDetailsModel,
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
			);?>
			<span class="label-helper">Enter value incl. operator and maintenance</span>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'operators_per_shift'); ?>
			<?php echo $form->error($machineDetailsModel, 'operators_per_shift'); ?>
			<?php echo $form->textField($machineDetailsModel, 'operators_per_shift', ['class' => 'span12 input-large']); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'hours_per_shift'); ?>
			<?php echo $form->error($machineDetailsModel, 'hours_per_shift'); ?>
			<?php echo $form->textField($machineDetailsModel, 'hours_per_shift', ['class' => 'span12 input-large']); ?>
		</div>
	</div>
	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'avg_yearly_use'); ?>
			<?php echo $form->error($machineDetailsModel, 'avg_yearly_use'); ?>
			<?php echo $form->textField($machineDetailsModel, 'avg_yearly_use', ['class' => 'span12 input-large']); ?>
			<span class="label-helper">Enter only net productive hours</span>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($machineDetailsModel, 'avg_yearly_maintenance_cost'); ?>
			<?php echo $form->error($machineDetailsModel, 'avg_yearly_maintenance_cost'); ?>
			<?php echo $form->textField($machineDetailsModel, 'avg_yearly_maintenance_cost', ['class' => 'span12 input-large']); ?>
			<span class="label-helper">Rough estimation in <?php echo Machines::model()::SYMBOL_CURRENCY_EURO; ?></span>
		</div>
	</div>