<?php
/* @var $this ProjectsController */
/* @var $model Projects */

$this->breadcrumbs = array(
    'Projects' => ['index'],
    $model->name,
);

$this->getMenu($model);
?>

<div class="row">
	<div class="span7">
    	<h1><?php echo Pmp::getModelIconImg($this)." $model->name"; ?></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', array(
            'model' => 'Projects',
            'buttonSize' => 'small',
            'htmlOptions' => ['class' => 'filter-btn'],
            'item' => $model,
            'url' => 'projects/approval',
        ));?>
		<br>
		<?php echo "Status: " . ProjectsMilestones::getStatusMarkup($model->status); ?>
	</div>
</div>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
    'data' => $model,
    'attributes' => array(
        array(
            'label' => 'Plant', 
            'type' => 'raw', 
            'value' => function ($data) {
                return CHtml::link($data->plant->name, array('/plants/view', 'id' => $data->plant->id)) . ", " . $data->plant->country . ", " . $data->plant->divisionname;
            }),
        'name',
        array(
            'label' => 'Project Dates', 
            'value' => function ($data) {
                return "Start: $data->start_date | End: $data->end_date | Update: $data->change_date";
            }),
        array(
            'label' => 'Cost Reduction', 
            'value' => function ($data) {
                return "target: " . number_format($data->cost_target, 2) . " € | actual: " . number_format($data->cost_actual, 2) . " €";
            }),
        array(
            'label' => 'Invest', 
            'value' => function ($data) {
                return "planned: " . number_format($data->invest_planned, 2) . " € | realized: " . number_format($data->invest_realized, 2) . " €";
            }),
        'active:boolean',
    ),
));?>

<?php if ($model->notes != "") {
    echo CHtml::tag('div', ['class' => 'well'], Yii::app()->format->md($model->notes));
}?>

<h2>Approval</h2>
<table class="table table-striped">
	<tr>
		<td><span class="<?php echo $model->doi == 1 ? "label label-success" : ""; ?>">DoI 1</span></td>
		<td><span class="<?php echo $model->doi == 2 ? "label label-success" : ""; ?>">DoI 2</span></td>
		<td><span class="<?php echo $model->doi == 3 ? "label label-success" : ""; ?>">DoI 3</span></td>
		<td><span class="<?php echo $model->doi == 4 ? "label label-success" : ""; ?>">DoI 4</span></td>
		<td><span class="<?php echo $model->doi == 5 ? "label label-success" : ""; ?>">DoI 5</span></td>
	</tr>
	<tr>
		<td class="<?php echo $model->doi == 1 ? "text-success" : "muted"; ?>"><span>Actions identified; potential evaluated</span></td>
		<td class="<?php echo $model->doi == 2 ? "text-success" : "muted"; ?>"><span>Potentials verified; Decision to implement</span></td>
		<td class="<?php echo $model->doi == 3 ? "text-success" : "muted"; ?>"><span>Measures initiated (work in progress</span>)</td>
		<td class="<?php echo $model->doi == 4 ? "text-success" : "muted"; ?>"><span>Implementation completed</span></td>
		<td class="<?php echo $model->doi == 5 ? "text-success" : "muted"; ?>"><span>Full P&L effect</span></td>
	</tr>
    <tr>
        <td></td><td></td><td></td><td></td>
        <td>
            <?php echo "Target Saving: ".CHtml::textField("cost_target", $model->cost_target, ['class' => 'span1', 'disabled' => 'disabled']); ?><br>
            <?php echo "Actual Saving: ".CHtml::textField("cost_actual", $model->cost_actual, ['class' => 'span1']); ?>
        </td>
    </tr>
    <tr>
        <td></td>
        <td>
        <div class="btn-group">
<?php
    $has2 = ProjectsTags::model()->findByAttributes(['projects_id' => $model->id, 'category' => 'approval', 'tag' => '2']);
    $has5 = ProjectsTags::model()->findByAttributes(['projects_id' => $model->id, 'category' => 'approval', 'tag' => '5']);

    if ($has2) {
        echo '<span type="any" id="label2" class="btn btn-success">DoI2 Approval</span> from '.$has2->change_date.'<br>\n';
        echo CHtml::ajaxButton('Withdraw',
            Yii::app()->createUrl('projects/deleteTag'), // Yii URL
            [
                'type' => 'POST',
                // populate the $_POST variable in the event handler with command and id
                'data' => 'js: {"delete":1, "id": ' . $has2->id . '}', 
                'success' => 'function(html) { $("#button2")[0].remove(); $("#label2")[0].classList.remove("btn-success"); $("#label2")[0].classList.add("btn-warning"); }',
            ], // jQuery selector
            ['class' => 'btn btn-progrid-primary', 'id' => 'button2']
        );
    }
    else {
        echo '<span type="any" id="label2" class="btn btn-warning">no DoI2 Approval</span><br>\n';
        echo CHtml::ajaxButton('Approve',
        Yii::app()->createUrl('projects/createTag', ['id' => $model->id]), // Yii URL
            [
                'type' => 'POST',
                // we emulate the submission of a form by properly passing attribute values as JS
                'data' => 'js: {"ProjectsTags": {"tag": "2", "category": "approval", "change_date": 0} }', 
                // we could do a very smart ajax update with jquery to modify the existing items but we just reload the page
                // 'success' => 'function(html) { $("#button2")[0].remove(); $("#label2")[0].classList.remove("btn-warning"); $("#label2")[0].classList.add("btn-success"); }',
                'success' => 'function(html) { location.reload(); }',
            ], // jQuery selector
            ['class' => 'btn btn-progrid-primary', 'id' => 'button2']
        );
    }
?>
    </div>
    </td><td></td><td></td><td>
    <div class="btn-group">
<?php
    if ($has5) {
        echo '<span type="any" id="label5" class="btn btn-success">DoI5 Approval</span><br>\n';
        echo CHtml::ajaxButton('Withdraw',
            Yii::app()->createUrl('projects/deleteTag'), // Yii URL
            [
                'type' => 'POST',
                // populate the $_POST variable in the event handler with command and id
                'data' => 'js: {"delete":1, "id": ' . $has5->id . '}', 
                'success' => 'function(html) { $("#button5")[0].remove(); $("#label5")[0].classList.remove("btn-success"); $("#label5")[0].classList.add("btn-warning"); }',
            ], // jQuery selector
            ['class' => 'btn btn-progrid-primary', 'id' => 'button5']
        );
    }
    else {
        echo '<span type="any" id="label5" class="btn btn-warning">no DoI5 Approval</span><br>\n';
        echo CHtml::ajaxButton('Approve',
            Yii::app()->createUrl('projects/createTag', ['id' => $model->id]), // Yii URL
            [
                'type' => 'POST',
                // we emulate the submission of a form by properly passing attribute values as JS
                'data' => 'js: {"ProjectsTags": {"tag": "5", "category": "approval", "change_date": 0}, "cost_actual": $("#cost_actual")[0].value }', 
                'success' => 'function(html) { location.reload(); }',
            ], // jQuery selector
            ['class' => 'btn btn-progrid-primary', 'id' => 'button5']
        );
    }
    echo '</div>';
    // remove those tags from the list which are already assigned
?>
</td></tr>
</table>