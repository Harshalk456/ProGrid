<div class="row-fluid">
	<div class="span7">
        <h2><?php echo Pmp::getModelIconImg('Kpi');?> KPI</h4>
	</div>
	<div class="pull-right">
        <?php echo CHtml::link('Add KPI', array('ProjectsKpi/create', 'projects_id' => $model->id), ['class' => 'btn btn-progrid-primary']); ?>
	</div>
</div>

<?php
$projectKpiDataProvider = new CActiveDataProvider('ProjectsKpi', array(
    'criteria' => array('condition' => 'projects_id=' . $model->id,
    )));
if ($projectKpiDataProvider->totalItemCount > 0) {
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'projects-kpi-grid',
        'dataProvider' => $projectKpiDataProvider,
        'type' => 'striped',
        'columns' => array(
            array(
                'name' => 'KPI',
                'value' => function ($data) {
                    echo CHtml::link($data->kpi, array('ProjectsKpi/update', 'id' => $data->id));
                },
            ),
            'initial',
            'target',
            'achieved',
            array(
                'name' => 'Operation',
                'value' => function ($data) {
                    echo '<a class="deletekpi" href="#" targetid="' . $data->id . '"><i class="icon-trash"></i>';
                },
            ),
        ),
    ));
}?>

<script>
// the script for dispatching delete which is triggered by the link in the grid view. Delete is only accepted as POST request
jQuery(function($) {
	jQuery('body').on('click','a.deletekpi', function() {
	  	if (confirm('Are you sure you want to delete this KPI?')) {
			var parent = this.parentElement.parentElement;
  		    jQuery.ajax({
				'type': 'POST',
				'data': {},
				'url': '/index.php?r=ProjectsKpi/delete&ajax=true&id=' + this.attributes.targetid.value,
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