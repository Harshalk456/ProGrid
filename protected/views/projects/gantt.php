<?php
/* @var $this ProjectsController */
/* @var $projects Projects (array) */

Yii::app()->ytk->register('mermaid');

$this->breadcrumbs = [
    'Projects' => ['index'],
    'Gantt',
];
?>

<div class="row">
    <div class="span3"><h1><?php echo Pmp::getModelIconImg($this)." Project"; ?> Project Overview</h1></div>
        <div class="pull-right">
            <?php 
                // create a plant-wise selector (in addition to division wise)
                $buttons = [];
                foreach (Plants::filterKeyValue("all", 'id', 'name', Plants::plant) as $id => $name)
                    $button[] = ['label' => $name, 'url' => ['projects/gantt', 'division' => $id, 'type' => $type]];
                $this->widget('bootstrap.widgets.TbButtonGroup', array(
                    'size' => 'small', // null, 'large', 'small' or 'mini'
                    'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
                    'htmlOptions' => ['class' => 'filter-btn'],
                    'buttons' => array(
                        array('label' => 'Plants', 'url' => '#', 'active' => true, 'items' => $button),            
                    ),
                ));
                // create a division-wise selector
                Pmp::createFilterButtons([
                    'division' => Plants::getDivisionsFilter(), 
                    'type' => [],
                ], ['division' => $division, 'type' => $type]);
                // create project type filter
                $buttons = [];
                $buttons[] = ['label' => 'all', 'url' => ['projects/gantt', 'division' => $division]];
                foreach (ProjectsTypes::model()->findAll() as $project_type)
                    $buttons[] = ['label' => $project_type->name, 'url' => ['projects/gantt', 'division' => $division, 'type' => $project_type->projects_types_id]];

                    $this->widget('bootstrap.widgets.TbButtonGroup', [
                    'size' => 'small',
                    'type' => 'null',
                    'htmlOptions' => ['class' => 'filter-btn'],
                    'buttons' => [
                        [
                            'label' => 'Type',
                            'items' => $buttons,
                        ]
                    ],
                ]); 
            
            ?>
        </div>
    </div>

<div class="mermaid">
gantt
dateFormat  YYYY-MM-DD
section Duration
<?php echo "Productivity program: $start_date, $end_date\n"; 
foreach ($projects as $project) {
    $name = preg_replace("/\r|\n|:|,|;/", " ", $project->name);
    if (strlen($name) > 50) {
        $name = substr($name, 0, 50) . " ...";
    }

	// give proper beginning of tasks if not set; we must not save this change in starting time to the database
	if ($project->start_date == "0000-00-00") {
		$project->start_date = "2020-01-01";
	}

	//project markup based on DoI
	if ($project->doi == 5)
		echo $name . ": done, id$project->id, $project->start_date, $project->end_date\n";
	else if ($project->doi <= 2)
		echo $name . ": active, id$project->id, $project->start_date, $project->end_date\n";
	else
		echo $name.": crit, id$project->id, $project->start_date, $project->end_date\n";
    echo "click id$project->id href \"".Yii::app()->createUrl('projects/view', ['id' => $project->id])."\"\n";
}
?>
</div>

<script>
    // marmaid cannot handle proper coloring of the bars in gantt, so we firstly generated the diagram
    // and then change the coloring for each bar by JS. Fortunately, the rect representing the bars can be 
    // identified from their project ids e.g. 'id123'; also the text inside could be select with id123-text
    // coloring could be further improved by showing delay 
    $(document).ready(function () {
        setTimeout(function() {
            <?php foreach ($projects as $project) {
                // coloring of filling based on doi
                switch ($project->doi) {
                    case 1: echo "$('#id$project->id').css({fill:'rgb(230,0,50)'});"; break;     // gea traffic light red
                    case 2: echo "$('#id$project->id').css({fill:'rgb(245,215,65)'});"; break;   // gea traffic light yellow
                    case 3: echo "$('#id$project->id').css({fill:'rgb(31,157,255)'});"; break;  // gea light blue
                    case 4: echo "$('#id$project->id').css({fill:'rgb(200,215,65)'});"; break; // green/yellow
                    case 5: echo "$('#id$project->id').css({fill:'rgb(120,185,40)'});"; break;    // gea traffic light green
                }
                // coloring of border based on delay
                if ($project->doi < 4 && $project->end_date < date("Y-m-d")) 
                    echo "$('#id$project->id').css({stroke:'rgb(230,0,50)'});";
                else
                    echo "$('#id$project->id').css({stroke:'rgb(0,0,0)'});";
            } ?>
        }, 0);
    });
</script>