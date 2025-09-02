<?php
/* @var $this KnowledgebaseController */
/* @var $model Knowledgebase */

$this->breadcrumbs = [
	'Knowledgebases' => ['index'],
	'Create',
];

$this->getMenu();
?>

<h1>Create Knowledgebase</h1>

<?php echo $this->renderPartial('_form', ['model' => $model]); ?>