<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm', array(
	'action' => Yii::app()->createUrl($this->route),
	'method' => 'get',
)); ?>

	<?php echo $form->textFieldRow($model, 'knowledgebase_id', array('class' => 'span5')); ?>

	<?php echo $form->textAreaRow($model, 'model', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'src_id', array('class' => 'span5')); ?>

	<?php echo $form->textAreaRow($model, 'embedding_model', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<?php echo $form->textFieldRow($model, 'updated_at', array('class' => 'span5')); ?>

	<?php echo $form->textAreaRow($model, 'embedding', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

	<div class="form-actions">
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'type' => 'primary',
			'label' => 'Search',
		)); ?>
	</div>

<?php $this->endWidget(); ?>
