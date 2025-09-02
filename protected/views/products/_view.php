<?php
/* @var $this ProductsController */
/* @var $data Product */
?>
<?php
	// Initializing the model just once and getting the data as array
	$plantService = new PlantService;
	$plantData = $plantService->getPlantData($data->id);
	$bookedHours = BookedHours::model()->findAllByAttributes(array('products_id' => $data->id));
?>

<div class="view">
	<div class="main-product-info">
		<div class="row-fluid">
			<div class="span8">
				<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>
				<?php echo CHtml::link(CHtml::encode($data->name), array('view', 'id' => $data->id)); ?>
			</div>
			<div class="span2 offset2">
				<a class="pull-right" data-toggle="collapse" href="#product-information-<?php echo $data->id; ?>" aria-expanded="false" aria-controls="product-information-<?php echo $data->id; ?>">
					Details <i class="more-icon icon-chevron-down"></i>
				</a>
			</div>
		</div>
		<div class="row-fluid">
			<div class="span12">
				<b><?php echo CHtml::encode($data->getAttributeLabel('description')); ?>:</b>
				<?php echo CHtml::encode($data->description); ?>
			</div>
		</div>
		<div class="row-fluid">
			<div class="span6">
				<b><?php echo CHtml::encode($data->getAttributeLabel('plant_name')); ?>:</b>
				<?php echo CHtml::link($plantData['plant_name'], array('/plants/view', 'id' => $plantData['ids']['plant'])); ?>
			</div>
			<div class="span6">
				<b><?php echo CHtml::encode($data->getAttributeLabel('plant_region')); ?>:</b>
				<?php echo $plantData['plant_region']; ?>
			</div>
		</div>
	</div>

	<div class="collapse" id="product-information-<?php echo $data->id; ?>">
		<div class="row-fluid">
			<div class="span6">
				<b><?php echo CHtml::encode($data->getAttributeLabel('plant_division')); ?>:</b>
				<?php echo $plantData['plant_division']; ?>
			</div>
			<div class="span6">
				<b><?php echo CHtml::encode($data->getAttributeLabel('plant_country')); ?>:</b>
				<?php echo $plantData['plant_country']; ?>
			</div>
		</div>
		<div class="row-fluid">
			<div class="span6">
				<b><?php echo CHtml::encode($data->getAttributeLabel('leading_plant_code')); ?>:</b>
				<?php echo $plantData['leading_plant_code']; ?>
			</div>
		</div>
		<div class="row-fluid">
			<div class="span6">
				<b><?php echo CHtml::encode($data->getAttributeLabel('is_cost_configured')); ?>:</b>
				<?php echo CHtml::encode(($data->is_cost_configured == 0) ? "No" : "Yes"); ?>
			</div>
			<div class="span6">
				<b><?php echo CHtml::encode($data->getAttributeLabel('quantity')); ?>:</b>
				<?php echo CHtml::encode($data->quantity); ?>
			</div>
		</div>
		<div class="row-fluid">
			<div class="span6">
				<b><?php echo CHtml::encode($data->getAttributeLabel('yearly_booked_hours')); ?>:</b>
				<?php echo CHtml::encode($data->yearly_booked_hours); ?>
			</div>
		</div>
	<br />
		<?php if (count($bookedHours) > 0) { ?>
			<div class="row-fluid">
				<div class="span12">
					<b><?php echo CHtml::encode('Yearly booked hours per production technology for product'); ?>:</b>
					<?php foreach ($bookedHours as $bookedHour) { ?>
						<br /><?php echo '<b>Booked Hours for Production Technology:</b> ' . $bookedHour->productionTechnology->activity_name; ?> <br />
						<?php echo '<b>Year:</b> ' . $bookedHour['year'] . ' '; ?><br/>
						<?php echo '<b>Value:</b> ' . $bookedHour['value'] . ' '; ?><br />
					<?php } ?>
				</div>
			</div>
		<?php } ?>
	</div>
</div>
