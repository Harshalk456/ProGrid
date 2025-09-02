<?php
/* @var $this UserPoliciesController */
/* @var $model UserPolicies */
/* @var $form CActiveForm */

$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
	'id' => 'user-policies-form',
	'enableAjaxValidation' => false,
	'type' => 'vertical',
)); ?>

	<p class="help-block">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<div class="span8">
			<?php echo $form->label($model, 'user_id'); ?>
			<?php echo $form->dropDownList($model, 'user_id', CHtml::listdata(User::model()->findAll(['order' => 'username ASC']), 'id', 'username'), ['class' => 'span5']); ?>
			<?php echo $form->error($model, 'user_id'); ?>
		</div>
	</div>

	<div class="row">
		<div class="span8">
			<?php echo $form->label($model, 'assets'); ?>
			<?php echo "<i>Hint</i>: Valid tags are: ".implode(", ", MachinesTags::getTagList()); ?>
			<?php echo "Asset Policies are formed by JSON strings with key value pairs where the keys come from the list of valid tags and the assigned values are those tags defined in the machine table.<br>"; ?>
			<?php echo $form->textArea($model, 'assets', ['class' => 'span8']); ?>
			<pre id="purified"></pre>
			<p id="assetmessage"></p>
			<?php echo $form->error($model, 'assets'); ?>
		</div>
	</div>

	<div class="row">
		<div class="span8">
			<?php echo $form->label($model, 'data'); ?>
			<?php echo $form->checkBoxList($model, 'data', UserPolicies::getDataList()); ?>
			<?php echo $form->error($model, 'data'); ?>
		</div>
	</div>

	<div class="">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => $model->isNewRecord ? 'Create' : 'Save',
		)); ?>
	</div>

<?php $this->endWidget(); ?>

<script>
	$('#UserPolicies_assets').on('keyup', function () {
		try {
			var data = JSON.parse(this.value);
			$('#purified').html( JSON.stringify(data) );
			var res = "Valid JSON. ";
			for (let key in data) {
				let value = data[key];
				if (value.constructor === Array) {
					// fine
				} else {
					res += "WARNING: " + key + " is not an array. ";
				}
			}
			$('#assetmessage').html(res);
		} catch (e) {
			$('#assetmessage').html("No Valid JSON");
			$('#purified').html("");
		}
	});
</script>