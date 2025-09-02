<div class="row-fluid">
	<div class="span7">
        <h2><?php echo Pmp::getModelIconImg('ProjectsMilestones');?> Project Milestones</h4>
	</div>
	<div class="pull-right">
        <?php echo CHtml::link('Add Milestone', array('ProjectsMilestones/create', 'project_id' => $model->id, 'milestone_no' => count($model->milestones) + 1), ['class' => 'btn btn-progrid-primary']); ?>
	</div>
</div>

<?php
$projectMilestonesDataProvider = new CActiveDataProvider('ProjectsMilestones', array(
    'criteria' => array(
        'condition' => 'project_id=' . $model->id,
        'order' => 'target ASC',
    )));

if ($projectMilestonesDataProvider->totalItemCount > 0) {
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'projects-grid',
        'type' => 'striped',
        'dataProvider' => $projectMilestonesDataProvider,
        'columns' => array(
            array(
                'name' => 'Deliverables',
                'value' => function ($data) {
                    echo CHtml::link($data->deliverables, array('ProjectsMilestones/update', 'id' => $data->id));
                },
            ),
            'target',
            'expected',
            array(
                'name' => 'Status',
                'value' => 'raw',
                'value' => function ($data) {
                    echo ProjectsMilestones::getStatusMarkup($data->status);
                },
            ),
            array(
                'name' => 'Operation',
                'value' => function ($data) {
                    echo '<a class="deletems" href="#" targetid="' . $data->id . '"><i class="icon-trash"></i>';
                },
            ),
        ),
    ));

}

// the following block is unfinished code to allow editing of milestones in place
if (UserIdentity::hasRole(['preview', 'superadmin'])) {
    //  add a begin Form here
    echo CHtml::beginForm();

    // add a submit button at the end of the header
    $this->widget('bootstrap.widgets.TbButton', array(
        'buttonType' => 'submit',
        'type' => 'primary',
        'label' => 'Update Milesteones',
    ));

    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'projects-grid',
        'type' => 'striped',
        'dataProvider' => $projectMilestonesDataProvider,
        'columns' => array(
            [
                'name' => 'No',
                'value' => function($data) {
                    echo CHtml::hiddenField("projectsmilestones[$data->id][id]", $data->id).
                        CHtml::hiddenField("projectsmilestones[$data->id][project_id]", $data->project_id);
                    echo CHtml::textField("projectsmilestones[$data->id][value]", $data->milestone_no, ['class' => 'span1']);
                },
            ],
            [
                'name' => 'Deliverables',
                'value' => function ($data) {
                    echo CHtml::textField("projectsmilestones[$data->id][deliverables]", $data->deliverables);
                },
            ],
            [
                'name' => 'Target',
                'value' => function ($data) {
                    echo CHtml::textField("projectsmilestones[$data->id][target]", $data->target, ['class' => 'span2']);
                },
            ],
            [
                'name' => 'expected',
                'value' => function ($data) {
                    echo CHtml::textField("projectsmilestones[$data->id][expected]", $data->expected, ['class' => 'span2']);
                },
            ],
            array(
                'name' => 'Status',
                'value' => function ($data) {
                    echo CHtml::dropDownList("projectsmilestones[$data->id][status]", $data->status, [
                        '1' => 'on track (green)',
                        '2' => 'behind schedule (yellow)',
                        '3' => 'action needed (red)',
                    ], ['class' => 'span2']); 
                },
            ),
            // array(
            //     'name' => 'Operation',
            //     'value' => function ($data) {
            //         echo '<a class="deletems" href="#" targetid="' . $data->id . '"><i class="icon-trash"></i>';
            //     },
            // ),
        ),
    ));
    echo CHtml::endForm(); 
}
?>

<div class="mermaid">
gantt

dateFormat  YYYY-MM-DD
section Duration
<?php echo "Start: $model->start_date, $model->end_date\n"; ?>
section Milestones
<?php

$milestones = $projectMilestonesDataProvider->getData();

foreach ($milestones as $milestone) {
    // we use a regex replacement to remove linebreaks from the string deliverables as mermaid cannot handle linebreaks
    // we also replace the following special characters ":" ","
	$deliverable = preg_replace("/\r|\n|:|,|;/", " ", $milestone->deliverables);
	
    if (strlen($deliverable) > 50) {
        $deliverable = substr($deliverable, 0, 50) . " ...";
	}
	
    // truncate the string to max of 50 characters
    echo $deliverable . ": " . ($milestone->status == 1 ? 'done,' : 'crit,') . " $milestone->target, 3d\n";
}
?>
</div>

<script>
// the script for dispatching delete which is triggered by the link in the grid view. Delete is only accepted as POST request
jQuery(function($) {
    jQuery('body').on('click','a.deletems', function() {
	  	if (confirm('Are you sure you want to delete this Milestone?')) {
			var parent = this.parentElement.parentElement;
  		    jQuery.ajax({
				'type': 'POST',
				'data': {},
				'url': '/index.php?r=ProjectsMilestones/delete&ajax=true&id=' + this.attributes.targetid.value,
				'cache': false,
				'success': function(html) {
					// remove the visual representation of the deleted elements (i.e. the row in the table)
					parent.remove();
				},
				'error': function(jqXHR, status, errorThrown ) {
					alert("Error while deleting element. " + status + " " + errorThrown);
				}
			});
	  		return false;
  		} else {
  			return false;
        }
	});
});
</script>