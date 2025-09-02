<?php
/* @var $this ProductsController */
/* @var $model Products */
/* @var $productPlants ProductPlants */
/* @var $form CActiveForm */
?>
<?php 
	$bookedHoursService = new BookedHoursService;
	$bookedHours = $bookedHoursService->getProductionTechnologiesForUpdate($model->id);
	$counter = 1;
?>

<div class="form">
	<?php $form = $this->beginWidget('CActiveForm', array(
		'id' => 'products-form',
		'enableAjaxValidation' => false,
	)); ?>
	<p class="note">Fields with <span class="required">*</span> are required.</p>
	<?php echo $form->errorSummary(array($model, $productPlants)); ?>
	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($model, 'Plant name'); ?>
			<?php echo $form->dropDownList(
				ProductPlants::model(),
				'plant_id',
				CHtml::listdata(Plants::model()->active()->findAll(['order' => 'name ASC']), 'id', 'name'),
				array(
					'class' => 'input-large span12',
					'options' => array(
						$model->productPlants[0]['plant_id'] => array(
							'selected' => true,
							)
						),
						)
					); ?>
			<span class="label-helper">GEA Site of Product assembly</span>
			<?php echo $form->error($model, 'name'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($productPlants, 'leading_plant_code'); ?>
			<?php echo $form->textField($productPlants, 'leading_plant_code', array(
				'value' => $model->productPlants[0]->leading_plant_code,
				'class' => 'span12',
			));
			?>
			<span class="label-helper">GEA Site of Product Engineering Origin. Enter the six digit code</span>
			<?php echo $form->error($productPlants, 'leading_plant_code'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'name'); ?>
			<?php echo $form->textField($model, 'name', ['class' => 'span12']); ?>
			<span class="label-helper">Please use the commercial name of the product.</span>
			<?php echo $form->error($model, 'name'); ?>
		</div>
	</div>
	<div class="row-fluid">
		<div class="span8">
			<?php echo $form->labelEx($model, 'description'); ?>
			<?php echo $form->textField($model, 'description', ['class' => 'input-xxlarge span12']); ?>
			<?php echo $form->error($model, 'description'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'product_group_id'); ?>
			<?php echo $form->dropDownList(
				$model,
				'product_group_id',
				CHtml::listdata(ProductGroups::model()->findAll(), 'product_group_id', 'product_group_name'),
				array(
					'class' => 'input-large span12'
				)
			); ?>
			<?php echo $form->error($model, 'product_group_id'); ?>
		</div>
	</div>
	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($model, 'is_cost_configured'); ?>
			<?php echo $form->dropDownList(
				$model,
				'is_cost_configured',
				['1' => 'Yes', '0' => 'No'],
				['class' => 'span12'],
			);
			?>
			<span class="label-helper">Select yes if this is a standardized product.</span>
			<?php echo $form->error($model, 'is_cost_configured'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'quantity'); ?>
			<?php echo $form->textField($model, 'quantity', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'quantity'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'yearly_booked_hours'); ?>
			<?php echo $form->textField($model, 'yearly_booked_hours', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'yearly_booked_hours'); ?>
		</div>
	</div><br />

	<div id="production_technologies">
		<h4>Yearly booked hours per production technology for product</h4>
		<span>Check the box next to the production technology you want to select.</span>
		<div class="accordion" id="accordion2">
			<?php foreach ($bookedHours as $key => $bookedHourEntry): ?>
			<?php $class = substr($key, 0, 3) !== 'E/P' ?  substr($key, 0, 3) : 'pro'; ?>
			<?php $isOpen = $key === 'Assembly' ?  'in' : ''; ?>
				<div class="accordion-group">
					<div class="accordion-heading">
						<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion2" href="#collapse-<?php echo $class;?>">
							<?php echo ucfirst($key); ?>
						</a>
					</div>
					<div id="collapse-<?php echo $class;?>" class="accordion-body collapse <?php echo $isOpen; ?>">
					<div class="accordion-inner">
					<?php foreach ($bookedHourEntry as $key => $bookedHour) : ?>
						<div class="row-fluid">
							<div class="span1">
								<?php echo CHtml::checkBox(
									'technology_id_' . $counter,
									$bookedHour['dbValues']['checked'],
									array(
										'class' => 'production-checkbox',
										'value' => $bookedHour['production_technology_id'],
									)
								); ?>
								<?php echo $form->error(BookedHours::model(), 'production_technology_id'); ?>
							</div>
							<div class="span5 activity_name" id=<?php echo 'production_technology_name_' .  $counter; ?>>
								<?php echo $form->labelEx(ProductionTechnologies::model(), $bookedHour['name']); ?>
								<span class="small help-block"><?php echo $bookedHour['definition']; ?></span>
							</div>
							<div class="span2">
								<?php echo $form->labelEx(BookedHours::model(), "Year"); ?>
								<?php echo $form->textField(
									BookedHours::model(),
									"[$key]year",
									array(
										'id' => 'technology_year_' . $counter,
										'class' => 'span12 year-input technology-field',
										'style' => 'width:100%',
										'placeholder' => 'Year',
										'name' => 'technology_year_' . $counter,
										'value' => ($bookedHour['dbValues']['year'] !== 0) ? $bookedHour['dbValues']['year'] : '',
									)
								); ?>
							</div>
							<div class="span2">
								<?php echo $form->labelEx(BookedHours::model(), 'value', array(
										'class' => 'booked-value-label'
									)); ?>
								<?php echo $form->textField(
									BookedHours::model(),
									"[$key]year",
									array(
										'id' => 'technology_value_' . $counter,
										'class' => 'span12 value-input technology-field',
										'style' => 'width:100%',
										'placeholder' => 'Value',
										'name' => 'technology_value_' . $counter,
										'value' => ($bookedHour['dbValues']['value'] !== 0) ? $bookedHour['dbValues']['value'] : '',
									)
								); ?>
							</div>
							<div>
								<?php echo $form->hiddenField(BookedHours::model(), "[$key]id", array(
									'name' => 'technology_booked_' . $counter,
									'value' => $bookedHour['dbValues']['booked_hours_id'])
									); ?>
							</div>
							<div class="span1 destination-operation">
							<label>Operations</label>
								<a class="deleteBookedHour" href="#" targetid="<?php echo $bookedHour['dbValues']['booked_hours_id']; ?>"><i class="icon-trash"></i></a>
							</div>
						</div>
						<?php $counter++;?>
					<?php endforeach; ?>
					</div>
					</div>
				</div>
			<?php endforeach;?>
		</div>
	</div>
	<div class="row buttons">
		<?php 
			$this->widget('bootstrap.widgets.TbButton', array(
				'buttonType' => 'submit',
				'type' => 'primary',
				'label' => 'Save',
				'htmlOptions' => array(
					'class' => 'btn btn-progrid-primary',
					'id' => 'update_product',
				),
			));
		?>
	</div>
	<?php $this->endWidget(); ?>
</div><!-- form -->

<script src="js/helpers/tooltips.js"></script>
<script src="js/products/deleteProducts.js"></script>
<script src="js/helpers/validationProductPages.js"></script>
<script src="js/products/updateProducts.js"></script>