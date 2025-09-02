<?php
/* @var $this ProjectsController */
/* @var $model Projects */

$this->breadcrumbs = array(
	'Projects' => ['index'],
    $model->name => array('view', 'id' => $model->id),
    'PPTX Export'
);

$this->getMenu($model);

// load plugin required for this page
Yii::app()->ytk->register('mermaid');
?>

<h1><?php echo Pmp::getModelIconImg($this)." PPTX-Export for $model->name"; ?></h1>

<p>Generate a project brief and compile all data for project  <?php echo "No. $model->id <i>$model->name</i>";?> as PPTX Slide Deck report.</p>

<?php 
    echo CHtml::link('Download PPTX', "assets/generated/project_id$model->id.pptx", ['class' => 'btn btn-progrid-primary']);
    $milestones = "";
    foreach ($model->milestones as $idx => $ms) {
        $milestones.= "$idx: $ms->deliverables ($ms->expected)\n";
    }
    $tags = "";
    foreach ($model->usecases as $idx => $uc) {
        $tags.= "$uc->name ";
    }    // fill the template
    $toot = new TinyPowerPointTemplate;

    // we need to purify the strings before plainly writing thme into the xml file (especially we must remove <,> as it conflicts with xml tags)
    $toot->filename = 'images/geacd_pt.pptx';
    $toot->outputfile = "assets/generated/project_id$model->id.pptx";
    // $toot->slideRange = [1,2];   // we can limited which slides are filled (but not control which files are in the file)

    $toot->mapping['TITLE'] = "$model->name";
    $toot->mapping['SUBTITLE'] = "(empty)";
    $toot->mapping['PLANT'] = $model->plant->name.", ".$model->plant->country.", ".$model->plant->divisionname;
    $toot->mapping['START'] = $model->start_date;
    $toot->mapping['END'] = $model->end_date;
    $toot->mapping['TAGS'] = $tags;
    $toot->mapping['INIT'] = substr($model->desc_initial,0,200);
    $toot->mapping['APPROACH'] = substr($model->desc_approach,0,200);
    $toot->mapping['OBJECTIVES'] =substr($model->desc_objectives,0,200);

    $toot->mapping['STATUS'] = ($model->status == 1) ? "On Track" : (($model->status==2) ? "Behind Schedule" : "action needed");

    $toot->mapping['SAVINGS'] = number_format($model->cost_target)." €";
    $toot->mapping['INVEST'] = number_format($model->invest_planned)." €";
    $toot->mapping['DOI'] = $model->doi;
    $toot->mapping['NOTES'] = $model->notes;
    $toot->mapping['MILESTONES'] = $milestones;
    $toot->mapping['FOOTNOTE'] = 'Project OnePager generated with ProGrid on '.date('d.m.Y').' | Copyright © 2020-2024 by Andreas Pott | Global Production | GEA Group AG.';

    $toot->run_all();
?>

<br><br>

<div class="alert alert-block"><b>Remark</b>: The Gantt Chart generation is currently not able to insert the gantt chart into the powerpoint file. Below is the picture; 
if you need the gantt chart in your slides, you can manually copy and paste the picture below!</div>

<canvas id="ganttctx" width="1280" height="640" style="visibility: hidden2;"></canvas>

<div class="mermaid" id="gantt" style="visibility: hidden">
gantt

dateFormat  YYYY-MM-DD
section Duration
<?php echo "Start: $model->start_date, $model->end_date\n"; ?>
section Milestones
<?php
	$dp = new CActiveDataProvider('ProjectsMilestones', array(
		'criteria' => array('condition' => 'project_id='.$model->id,
		'order' => 'target ASC',
	)));	
	$ms = $dp->getData();
	foreach ($ms as $m) {
		// we use a regex replacement to remove linebreaks from the string deliverables as mermaid cannot handle linebreaks
		// we also replace the following special characters ":" ","
		$deliverable = preg_replace( "/\r|\n|:|,|;/", " ", $m->deliverables );
		if (strlen($deliverable) > 50)
			$deliverable = substr($deliverable, 0, 50)." ...";	// truncate the string to max of 50 characters
		echo $deliverable.": ".($m->status==1?'done,':'crit,')." $m->target, 3d\n";
	}
?>
</div>

<script type="text/javascript" src="css/umd.js"></script>
<script>
    var imgData2;
    window.addEventListener('load', function () {
    var svg = document.getElementById('gantt').innerHTML;

    if (svg)
        svg = svg.replace(/\r?\n|\r/g, '').trim();

    var canvas = document.getElementById('ganttctx');
    const ctx = canvas.getContext('2d')
    c = canvg.Canvg.fromString(ctx, svg);
    c.start()
    imgData2 = canvas.toDataURL('image/png');
})
</script>