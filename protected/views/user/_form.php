<?php
/* @var $this UserController */
/* @var $model User */
/* @var $form CActiveForm */
?>
<div class="form">
	<?php $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
		'id' => 'user-form',
		'enableAjaxValidation' => false,
	));?>
	<p class="note">Fields with <span class="required">*</span> are required.</p>
	<?php echo $form->errorSummary($model); ?>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'username'); ?>
			<?php echo $form->textField($model, 'username', array('class' => 'span12', 'maxlength' => 128)); ?>
			<?php echo $form->error($model, 'username'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'password'); ?>
			<?php echo $form->passwordField($model, 'password', array('class' => 'span12', 'maxlength' => 128)); ?>
			<?php echo $form->error($model, 'password'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span12">
			<?php echo $form->labelEx($model, 'email'); ?>
			<?php echo $form->textField($model, 'email', array('class' => 'span12', 'maxlength' => 128)); ?>
			<?php echo $form->error($model, 'email'); ?>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span6">
			<?php echo $form->labelEx($model, 'role'); ?>
			<?php echo $form->checkBoxList($model, 'role', UserIdentity::getRoles()); ?>			
		</div>
		<?php echo CHtml::openTag('div', ['class' => 'span6']);
			// this implementation shall path the way to select RBAC homeplants from a list rather than typing in the numbers manually
			// however, there are issues 
			//  - for some selections the items do not seem to be properly identified (for unknown reasons)
			//  - the json generation creates an array of string that contain digits rather than a flat list of numbers
			$namesArray = CHtml::listData(Plants::model()->active()->findAll(['order' => 'name ASC']), 'id', 'name');
			$namesArray = Plants::filterColumn('all', 'name', [Plants::plant]);
			$preselect = [];
			if ($model->settings != "") {
				$data = $model->getSettings();
				$preselect = array_values($data['rbac']['homeplant'] ?? []);
			}

			echo $form->labelEx($model, 'Home Plant Helper');
			echo CHtml::listBox('selectedNames', $preselect, $namesArray, 
				array('multiple' => 'multiple', 'size' => 20, 'class' => 'input-block-level', 'style' => 'height: 700px !important;',
				'onChange' => 'updateSettings(true); $("p[name=target]").text("[" + $(this).val() + "]" );'
			));
			echo CHtml::closeTag('div'); ?>
	</div>

	<div class="row-fluid">
		<div id="settings_group" class="span12 control-group">
			<?php echo $form->labelEx($model, 'settings'); ?>
			<?php echo $form->textField($model, 'settings', ['class' => 'span12']); ?>
			<?php echo $form->error($model, 'settings'); ?>
			<input id="purified" class="span12 muted"  style="display: none;"></span><br>
			<span id="settings" class="">&nbsp;</span>
		</div>
	</div><br/>

	<div class="row-fluid buttons">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create' : 'Save',
		));?>
	</div>
	<?php $this->endWidget();?>
</div><!-- form -->

<script>
	// some minor automation to support rapid generation of accounts for standard situations
	$('#User_username').change( function() {
		$('#User_email').val($('#User_username').val()+"@gea.com");
	});
	$('#defaultRole').change( function() {
		$('#User_role').val('["' + $('#defaultRole').val() + '"]');
	});

	// update the user settings element based on the selection of the plants
	function updateSettings(updateSelf = false) {
		element = document.getElementById('User_settings');
		try {
			if (element.value == "")
				element.value = JSON.stringify({'rbac': {'homeplant':[]}});
			var data = JSON.parse(element.value);
			var res = "Valid JSON. ";
			var isRbac = false;
			// we walk through the structure of data and see if expected data is in 

			// 1. Prüfen, ob data ein Objekt ist (kein Array)
			if (typeof data === 'object' && data !== null && !Array.isArray(data)) {

				// 2. Prüfen, ob der Schlüssel "rbac" existiert
				if ('rbac' in data) {

					// 3. Prüfen, ob data.rbac ein Objekt ist (kein Array)
					if (typeof data.rbac === 'object' && data.rbac !== null && !Array.isArray(data.rbac)) {

						// 4. Prüfen, ob der Schlüssel "homeplant" existiert
						if ('homeplant' in data.rbac) {

							// 5. Prüfen, ob data.rbac.homeplant ein flaches Array ist
							if (Array.isArray(data.rbac.homeplant) &&
								data.rbac.homeplant.every(item => typeof item !== 'object')) {

							res += "JSON is a Valid User Setting";
							isRbac = true;
							} else {
								res += "homeplant must be a plain array. ";
							}

						} else {
							res += "Key 'homeplant' missing. ";
						}
					} else {
						res += "'rbac' must be an object (nested array with key 'homeplant').";
					}
				} else {
					res += "Warning: Key 'rbac' missing. ";
				}
			} else {
				res += "JSON for 'settings' is no JSON object. ";
			}

			// try to insert the selection of the plant box into string
			// var plants = JSON.parse($('p[name=target]'));
			$('#settings_group').removeClass('error');
			if (isRbac)
				data["rbac"]["homeplant"] = $('#selectedNames').val();
			$('#purified').val( JSON.stringify(data) );
			$('#settings').html(res);
			if (updateSelf)
				$('#User_settings').val( JSON.stringify(data) );
		} catch (e) {
			// something went wrong during update; possibly the JSON conversion failed
			$('#settings_group').addClass('error');
			$('#purified').val("N/A");
			$('#settings').html("Settings are no valid JSON");
		}
	}

	// register callback
	$('#User_settings').on('keyup', function () {
		updateSettings();
	});
</script>