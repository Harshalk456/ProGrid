<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method' => 'get',
)); ?>

	<?php echo $form->textFieldRow($model,'id', ['class' => 'span5']); ?>

	<?php echo $form->textAreaRow($model,'shortname', ['rows' => 6, 'cols' => 50, 'class' => 'span8']); ?>

	<?php echo $form->textAreaRow($model,'name', ['rows' => 6, 'cols' => 50, 'class' => 'span8']); ?>

	<?php echo $form->textAreaRow($model,'description', ['rows' => 6, 'cols' => 50, 'class' => 'span8']); ?>

	<?php echo $form->textAreaRow($model,'category', ['rows' => 6, 'cols' => 50, 'class' => 'span8']); ?>

	<?php echo $form->textAreaRow($model,'unit', ['rows' => 6, 'cols' => 50, 'class' => 'span8']); ?>

	<?php echo $form->textAreaRow($model,'type', ['rows' => 6, 'cols' => 50, 'class' => 'span8']); ?>

	<div class="form-actions">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => 'Search',
		)); ?>
	</div>

<?php $this->endWidget(); ?>
