<?php
/* @var $this ProjectsController */
/* @var $projects Projects (array) */

$this->breadcrumbs = [
    'Projects' => ['index'],
    $model->name => ['view', 'id' => $model->id],
    'Similaritiy'
];
?>

<div class="row">
	<div class="span6">
		<h1><?php echo Pmp::getModelIconImg($this); ?> AI-Services: Similarity Search</h1>
	</div>
	<div class="pull-right">
    </div>
</div>

<div class="alert alert-info""><i>
    This experimental view shows how AI service provides a translated summary of project. The service 
    is meant to be useful but there is no guarantee that the translation is proper and complete, especially 
    technical terms are subject to errors. The output is generated on every query and changes bit on reload.
    It was observed that the generated content sometimes misses information which are in the original project brief.
</i></div>

<h2>ProGrid AI found these five projects to be similar</h2>
<?php
    echo "Reference Project: <b>$model->name</b> ($model->id) in ".$model->plant->name." | DoI $model->doi<br><br>";
    function renderOutput($ranking) {
        foreach (array_slice($ranking, 1, 5, true) as $id => $score) {
            $project = Projects::model()->findByPk($id);
            echo CHtml::tag('li', [], number_format($score, 4)." ".CHtml::link($project->name, ['projects/view', 'id' => $id])." ($id) in Plant: ".$project->plant->name." at DoI $project->doi");
        }
    }   

    // generate and render the output
    renderOutput($ranking);
?>

<?php Yii::app()->ytk->register('mermaid'); ?>
<h2>Relation Graph</h2>
<div class="mermaid">
<?php 
	// generate the chart
	echo "graph LR\n";
        foreach (array_slice($ranking, 0, 6, true) as $id => $score) {
            $project = Projects::model()->findByPk($id);
        // echo "\t$uc->name\n";
		$project->name = preg_replace("/[^a-zA-Z0-9\/\- ]/", "", $project->name);
		$project->name = wordwrap($project->name, 30, "<br>");	// allow for multi line textboxes in the chart
		echo "$project->id[$project->name]\n";
		echo 'click '.$project->id.' "'.Yii::app()->createUrl('projects/aisimilarity', ['id' => $project->id]).'" "Link"'."\n";
        if ($model->id != $project->id)
		    echo "$model->id --> $project->id\n";
	}
	echo "style $model->id stroke:#E60032,stroke-width:4px\n";
?>
</div>
