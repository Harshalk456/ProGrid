<?php
/* @var $this KnowledgebaseController */
/* @var $model Knowledgebase */

$this->breadcrumbs = [
	'Knowledgebases' => ['index'],
	$model->knowledgebase_id => ['view', 'id' => $model->knowledgebase_id],
	'Update',
];

$this->getMenu($model);
?>

<h1>Update Knowledgebase <?php echo $model->knowledgebase_id; ?></h1>

<?php echo $this->renderPartial('_form', ['model' => $model]); ?>