<?php
/* @var $this KnowledgebaseController */

$this->breadcrumbs = [
	'Knowledgebases' => ['index'],
    'Maintain'
];

$this->getMenu();
?>

<div class="row-fluid">
    <div class="span6">
		<h1>Knowledgebase Maintainace</h1>
    </div>
    <div class="pull-right">
    <?php $this->widget('bootstrap.widgets.TbButtonGroup', [
        'size' => 'small', 
        'type' => 'null', 
        'htmlOptions' => ['class' => 'filter-btn'],
        'buttons' => [
            ['label' => 'Reload', 'url' => ['knowledgebase/maintain'], 'htmlOptions' => []],
            ['label' => 'Clean', 'url' => ['knowledgebase/maintain', 'cmd' => 'clean'], 'htmlOptions' => []],
            ['label' => 'Generate', 'url' => ['knowledgebase/maintain', 'cmd' => 'update'], 'htmlOptions' => []],
            ['label' => 'Renew', 'url' => ['knowledgebase/maintain', 'cmd' => 'renew'], 'htmlOptions' => []],
        ],
    ]);?>
    </div>
</div>

<div class="row-fluid">
	<div class="span6 chart site-charter-chart">
		<?php
		// add a simple evaluation on completeness of the project database
		echo CHtml::tag('h3', [], 'Overall Status');

		echo CHtml::tag('li', [],  "Number of KB Entries for Projects: ". Knowledgebase::model()->countByAttributes(['model' => 'projects']));
		echo CHtml::tag('li', [],  "Number Project : ". Projects::model()->count());
		echo CHtml::tag('li', [],  "Number of KB Entries for Usecases: ". Knowledgebase::model()->countByAttributes(['model' => 'usecases']));
		echo CHtml::tag('li', [],  "Number Usecases : ". Usecases::model()->count());
		?>
	</div>
	<div class="span6 chart site-charter-chart">
		<?php
		// add a simple evaluation on completeness of the project database
		echo CHtml::tag('h3', [], 'Content');
		echo CHtml::tag('li', [], "Total Number of Items: ". Knowledgebase::model()->count());
		echo CHtml::tag('li', [], "Database Models: ". implode(", ",
			CHtml::listData(KnowledgeBase::model()->findAll(['distinct' => true]), 'model', 'model'))
		);
		echo CHtml::tag('li', [],  "Embedding Models: ". implode(", ",
			CHtml::listData(KnowledgeBase::model()->findAll(['distinct' => true]), 'embedding_model', 'embedding_model'))
		);
		?>
	</div>
</div>
<div class="row-fluid">
	<div class="span4 chart site-charter-chart">
		<?php
		echo CHtml::tag('h3', [], "Orphanted KB Entries ");
		echo CHtml::tag('p', [], "Knowledgebase items with no matching projects entries, most likely because the project was deleted in the meantime.");
		echo "$orphant_count items ";		
		$this->widget('bootstrap.widgets.TbButtonGroup', [
			'size' => 'small', 
			'type' => 'null', 
			'htmlOptions' => ['class' => 'filter-btn pull-right'],
			'buttons' => [
				['label' => 'Inspect', 'url' => ['knowledgebase/index', 'mode' => 'orphant'], 'htmlOptions' => []],
				['label' => 'Clean', 'url' => ['knowledgebase/maintain', 'cmd' => 'clean'], 'htmlOptions' => []],
			],
		]);	?>
	</div>
	<div class="span4 chart site-charter-chart">
		<?php
		echo CHtml::tag('h3', [], "Projects without KB Entry" );
		echo CHtml::tag('p', [], "No Knowledgebase items available for that projects, most likely because the project was created since the last update.");

		echo "$missing_count items ";
		$this->widget('bootstrap.widgets.TbButtonGroup', [
			'size' => 'small', 
			'type' => 'null', 
			'htmlOptions' => ['class' => 'filter-btn pull-right'],
			'buttons' => [
				['label' => 'Inspect', 'url' => ['knowledgebase/maintain', 'details' => 'missing_projects'], 'htmlOptions' => []],
				['label' => 'Generate', 'url' => ['knowledgebase/maintain', 'cmd' => 'update'], 'htmlOptions' => []],
			],
		]);	?>
	</div>
	<div class="span4 chart site-charter-chart">
		<?php
		echo CHtml::tag('h3', [], "Outdated KB Entries");
		echo CHtml::tag('p', [], "Entries that need an update because of recent changes in its connected projects");

		echo "$renewal_count items";

		$this->widget('bootstrap.widgets.TbButtonGroup', [
			'size' => 'small', 
			'type' => 'null', 
			'htmlOptions' => ['class' => 'filter-btn pull-right'],
			'buttons' => [
				['label' => 'Inspect', 'url' => ['knowledgebase/maintain', 'details' => 'renewal_projects'], 'htmlOptions' => []],
				['label' => 'Renew', 'url' => ['knowledgebase/maintain', 'cmd' => 'renew'], 'htmlOptions' => []],
			],
		]);	?>
	</div>
</div>

<?php
	if ($detailsProvider) {
		echo CHtml::tag('h2', [], 'Details on '.$_GET['details']);
		$this->widget('bootstrap.widgets.TbGridView', [
			'id' => 'projects-grid',
			'dataProvider' => $detailsProvider,
			'type' => 'striped',
			'pager' => [ // customize the pager control
				'class' => 'bootstrap.widgets.TbPager',
				'htmlOptions' => ['class' => 'pagination-progrid'],
				'displayFirstAndLast' => true,
			],
			'template' => '{items}',
			'columns' => [
				'plant:linkView',
				[
					'name' => 'Project Name',
					'value' => function($data){ echo CHtml::link($data->name, ["projects/view", "id" => $data->id]); },
				],
				'doi',
				'projectsTypes.name:text:Type',
				'change_date',
				'start_date',
			],
		]);
	}
?>
