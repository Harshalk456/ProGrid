<?php
/* @var $this KnowledgebaseController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Knowledgebases',
];

$this->getMenu();
?>

<h1>Knowledgebases</h1>

<?php $this->widget('bootstrap.widgets.TbListView', [
	'dataProvider' => $dataProvider,
	'template' => Ytk::paginationTemplate(),
	'itemView' => '_view',
]); ?>
