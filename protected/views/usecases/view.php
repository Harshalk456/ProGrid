<?php
/* @var $this UsecasesController */
/* @var $model Usecases */

$this->breadcrumbs = array(
	'Usecases' => ['index'],
	"$model->name #$model->usecases_id",
);

$this->getMenu($model);

// determine all information for dependency and potential chart
$uc = Usecases::model()->findByPk($_GET['id'] ?? 2);
$ucl = [];
$rels = [];
$root_id = $uc->usecases_id;
$uc->traverseDependent($ucl, $rels);
$sum = 0; foreach ($ucl as $u) $sum+=$u->total_potential;
$uc->traversePrerequisits($ucl, $rels);
?>

<div class="row">
	<div class="span7">
	    <h1><?php echo Pmp::getModelIconImg($this)." $model->name"; ?></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', array(
			'model' => 'Usecases',
			'buttonSize' => 'small',
			'htmlOptions' => ['class' => 'filter-btn'],
			'item' => $model,
			'url' => 'usecases/view',
		));?>
	</div>
</div>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'usecases_id',
		'name',
		'description:MD',
		'department:array',
		'tags',
		'data_url:link',
		'related_program',
		'digiStage',
		'business_value:MD',
		'business_effort:MD',
		array(
			'label' => 'Impact',
			'type' => 'raw',
			'value' => function($data) {
				$result = "";
				$result.= "Production Cost ";
				$labels = Usecases::getKpiImpactLevel();
				if (array_key_exists($data->production_cost, $labels))
					$result.= CHtml::tag('img', ['src' => './images/icons/General-Money-coins-bills_sRGB_VB.svg', 'width' => '32']).": ".$labels[$data->production_cost];
				else
					$result.= "N/A"; 

				$result.= " | Time ";
				$labels = Usecases::getKpiImpactLevel();
				if (array_key_exists($data->time, $labels))
					$result.= CHtml::tag('img', ['src' => './images/icons/BU-ValvesandPumps-ATO-fast-delivery_sRGB_VB.svg', 'width' => '32']).": ".$labels[$data->time];
				else
					$result.= "N/A"; 

				$result.= " | Quality ";
				$labels = Usecases::getKpiImpactLevel();
				if (array_key_exists($data->quality, $labels))
					$result.= CHtml::tag('img', ['src' => './images/icons/General-Best-practice_sRGB_VB.svg', 'width' => '32']).": ".$labels[$data->quality];
				else
					$result.= "N/A"; 

				$result.= " <br> Flexibility ";
				$labels = Usecases::getKpiImpactLevel();
				if (array_key_exists($data->flexibility, $labels))
					$result.= CHtml::tag('img', ['src' => './images/icons/Refrigeration-Heating-range_sRGB_VB.svg', 'width' => '32']).": ".$labels[$data->flexibility];
				else
					$result.= "N/A"; 

				$result.= " | Sustainability ";
				$labels = Usecases::getKpiImpactLevel();
				if (array_key_exists($data->sustainability, $labels))
					$result.= CHtml::tag('img', ['src' => './images/icons/procurement-sustainability_sRGB_VB.svg', 'width' => '32']).": ".$labels[$data->sustainability];
				else
					$result.= "N/A"; 
					
				return $result;
			},
		),
		'scope:array',
		[
			'label' => '#Roadmaps',
			'value' => function($data) {
				$results = array_count_values(array_map(function($data) {
					return $data->doi;
				}, $data->implementations));
				return "Completed Installations: ".($results[5] ?? "N/A")." | Planed Installations ".($results[1] ?? "N/A");
				return UsecasesImplementations::model()->countByAttributes(['usecases_id' => $data->usecases_id]);
			},
		],
		'total_potential:EUR',
		array(
			'label' => 'Dependent Potential',
			'value' => function($data) use($sum) { return number_format($sum,2)." EUR (including all dependent usecases)"; },
		),
	),
)); ?>

<div class="detail-view">
<h3>Usecase Dependencies</h3>
	<?php
		echo "<b>Allows</b>: ";
		foreach ($model->source as $src)
			echo CHtml::link($src->destUsecases->name, ['usecases/view', 'id' => $src->dest_usecases_id])." ";
		echo "<br><b>Requires</b>: ";
		foreach ($model->destination as $dest)
			echo CHtml::link($dest->srcUsecases->name, ['usecases/view', 'id' => $dest->src_usecases_id])." ";
		if (UserIdentity::hasRole('digicoordinator'))
			echo "<br>".CHtml::link('Add Dependency', ['UsecasesUsecases/create'], ['class' => 'btn btn-progrid-primary']);
?>
</div>

<?php Yii::app()->ytk->register('mermaid'); ?>
<center>
<div class="mermaid">
<?php 
	// generate the chart
	echo "graph TD\n";
    foreach ($ucl as $uc) {
        // echo "\t$uc->name\n";
		$name = preg_replace("/[^a-zA-Z0-9\/\- ]/", "", $uc->name);
		$name = wordwrap($name, 30, "<br>");	// allow for multi line textboxes in the chart
		echo "$uc->usecases_id[$name]\n";
		echo "style $uc->usecases_id fill:#0303B8,stroke:#0f0f0f,stroke-width:1px,color:#fff;\n";
		echo 'click '.$uc->usecases_id.' "'.Yii::app()->createUrl('usecases/view', ['id' => $uc->usecases_id]).'" "Link"'."\n";
    }
    foreach ($rels as $rel) {
		if ($rel->relation == "supports")
			echo "$rel->src_usecases_id-.-> $rel->dest_usecases_id\n";
		else
			echo "$rel->src_usecases_id--> $rel->dest_usecases_id\n";
	}
	echo "style $root_id stroke:#E60032,stroke-width:4px\n";
?>
</div>
</center>
<div class="detail-view">
	<h3>Implementation Dependencies</h3>
	Totally <?php echo CHtml::tag('b', [], count($model->implementations)); ?> implementattions registered in ProGrid. See:
	<?php echo CHtml::link('Implementation by Usecase', ['implementations/byUsecases','id' => $model->usecases_id]); ?>
</div>

<div class="detail-new">
	<h3>Projects implementing this usecase <small><a id="machine-list-toggle" data-toggle="collapse" data-target="#usecase">See more <i class="icon-chevron-down customize-icon-label"></i></a></small></h3>
	<div id="usecase" class="collapse" style="min-height:70px;">
		Totally <?php echo CHtml::tag('b', [], count($model->projects)); ?> implementattions registered in ProGrid. See
		<?php $saving = 0; foreach ($model->projects as $project) {
			$saving += $project->cost_actual;
			echo "<li>".CHtml::link($project->name, ['projects/view', 'id' => $project->id])."</li>\n"; 
		}?>
	</div>
	<?php echo "Total Savings: ".Yii::app()->format->formatEur($saving); ?>
</div>