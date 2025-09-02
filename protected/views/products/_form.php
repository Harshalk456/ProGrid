<?php
/* @var $this ProductsController */
/* @var $model Products */
/* @var $productPlantModel ProductPlants */
/* @var $form CActiveForm */
?>
<?php 
	$productionTechnologiesService = new ProductionTechnologiesService;
	$productionTechnologiesArray = $productionTechnologiesService->productionTechnologiesForHtml(); 
	$counter = 1; 
?>

<div class="form">
	<?php $form = $this->beginWidget('CActiveForm', array(
		'id' => 'products-form',
		'enableAjaxValidation' => false,
	)); ?>

	<p><i>Please enter full year figures for the previous years.</i></p>
	<p class="note">Fields with <span class="required">*</span> are required. Make sure you fill them in before clicking "Create".</p>
	<?php echo $form->errorSummary(array($model, $productPlantModel)); ?>

	<div class="row-fluid">
		<div class="span4">
			<?php echo $form->labelEx($model, 'Plant name'); ?>
			<?php echo $form->dropDownList(
				ProductPlants::model(),
				'plant_id',
				CHtml::listdata(Plants::model()->active()->findAll(['order' => 'name ASC']), 'id', 'name'),
				array(
					'class' => 'span12 input-large'
					)
				); ?>
				<span class="label-helper">GEA Site of Product assembly.</span>
			<?php echo $form->error($productPlantModel, 'plant_id'); ?>
		</div>
		<div class="span4">
			<?php echo CHtml::activeLabelEx($productPlantModel, 'leading_plant_code'); ?>
			<?php echo $form->textField($productPlantModel, 'leading_plant_code', ['class' => 'span12']); ?>
			<span class="label-helper">GEA Site of Product Engineering Origin. Enter the legal entity code.</span>
			<?php echo $form->error($productPlantModel, 'leading_plant_code', [], true, true); ?>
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
			<?php echo $form->textField($model, 'description', ['class' => 'span12 input-xxlarge']); ?>
			<?php echo $form->error($model, 'description'); ?>
		</div>
		<div class="span4">
			<?php echo $form->labelEx($model, 'product_group_id'); ?>
			<?php echo $form->dropDownList(
				$model,
				'product_group_id',
				CHtml::listdata(ProductGroups::model()->findAll(), 'product_group_id', 'product_group_name'),
				array(
					'class' => 'span12 input-large'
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
				['class' => 'span12']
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
	</div><br/>

	<div id="production_technologies">
		<h4>Yearly booked hours per production technology for product</h4>
		<span class="help-block">Check the box next to the production technology you want to select.</span>
		<div class="accordion" id="accordion2">
			<?php foreach ($productionTechnologiesArray as $key => $productionTechnologyEntry): ?>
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
						<?php foreach ($productionTechnologyEntry as $productionTechnology): ?>
							<div class="row-fluid">
								<div class="span1">
									<?php echo CHtml::checkBox(
										'technology_id_' . $counter,
										false,
										array(
											'value' => $productionTechnology[ProductionTechnologiesService::KEY_PRODUCTION_TECHNOLOGY_ID],
											'class' => 'production-checkbox',
										)
									); ?>
								</div>
								<div class="span7 activity_name" id=<?php echo 'production_technology_name_' .  $counter ?>>
									<?php echo $form->labelEx(ProductionTechnologies::model(), $productionTechnology[ProductionTechnologiesService::KEY_PRODUCTION_TECHNOLOGY_NAME]); ?>
									<span class="small help-block"><?php echo $productionTechnology['definition']; ?></span>
								</div>
								<div class="span2">
									<?php echo $form->labelEx(BookedHours::model(), 'year'); ?>
									<?php echo $form->textField(
										BookedHours::model(),
										'year',
										array(
											'id' => 'technology_year_' . $counter,
											'class' => 'span12 year-input technology-field',
											'style' => 'width:100%',
											'placeholder' => 'Year',
											'name' => 'technology_year_' . $counter,
										)
									); ?>
								</div>
								<div class="span2">
									<?php echo $form->labelEx(BookedHours::model(), 'value', array(
										'class' => 'booked-value-label'
									)); ?>
									<?php echo $form->textField(
										BookedHours::model(),
										'value',
										array(
											'id' => 'technology_value_' . $counter,
											'class' => 'span12 value-input technology-field',
											'style' => 'width:100%',
											'placeholder' => 'Value',
											'name' => 'technology_value_' . $counter,
										)
									); ?>
								</div>
							</div>
							<?php $counter++; ?>
						<?php endforeach;?>
					</div>
					</div>
				</div>
			<?php endforeach;?>
		</div>
	</div>
	<div class="row">
		<?php 
			// If the user is temporary, create a new button which redirects them to the create action after submit
			if (UserIdentity::hasRole("temporary")) {
				echo CHtml::hiddenField('workflow' , 'create');

				// this adds the parameter-value pair ('workflow': 'create') to the form data transported in _POST
				$this->widget('bootstrap.widgets.TbButton', array(
					'buttonType' => 'submit',
					'type' => 'primary',
					'label' => 'Create & New',
					'htmlOptions' => array(
						'class' => 'btn btn-progrid-primary',
						'id' => 'create_product',
					),
				));
			} else {
				$this->widget('bootstrap.widgets.TbButton', array(
					'buttonType' => 'submit',
					'type' => 'primary',
					'label' => 'Create',
					'htmlOptions' => array(
						'class' => 'btn btn-progrid-primary',
						'id' => 'create_product',
					),
				));
			}
		?>
	</div>
	<?php $this->endWidget(); ?>
</div><!-- form -->

<script src="js/helpers/tooltips.js"></script>
<script src="js/helpers/validationProductPages.js"></script>
<script src="js/products/createProducts.js"></script>