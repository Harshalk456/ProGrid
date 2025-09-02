<?php
/* @var $this KnowledgebaseController */
/* @var $model Knowledgebase */

$this->breadcrumbs = [
	'Knowledgebases' => ['index'],
	$model->knowledgebase_id,
];

$this->getMenu($model);
?>

<h1>View Knowledgebase #<?php echo $model->knowledgebase_id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', [
	'data' => $model,
	'attributes' => [
		'knowledgebase_id',
		'model',
		'src_id',
		'embedding_model',
		'updated_at',
		'embedding:array',
	],
]); ?>
