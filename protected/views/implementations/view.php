<?php
/* @var $this ImplementationsController */
/* @var $model Implementations */

$this->breadcrumbs = array(
	'Implementations' => ['index'],
	$model->name,
);

$this->getMenu($model);?>

<div class="row">
	<div class="span6">
		<h1><?php echo Pmp::getModelIconImg($this); ?> View Implementations <?php echo $model->name; ?></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', array(
			'model' => 'Implementations',
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttonSize' => 'small',
			'item' => $model,
			'url' => 'Implementations/view',
		)); ?>
	</div>
</div>

<?php
echo CHtml::link(
	'Go to Roadmap',
	['implementations/byPlants', 'id' => $model->plants_id],
	[
		'class' => 'btn btn-progrid-primary',
	]);

 $this->widget('bootstrap.widgets.TbDetailView', array(
	'data' => $model,
	'attributes' => array(
		'implementations_id',
		'name',
		'description',
		array(
			'label' => 'Plant',
			'type' => 'raw',
			'value' => function ($data) {
				return CHtml::link($data->plants->name, ['implementations/byPlants', 'id' => $data->plants_id]);
			},
		),
		'data_url:link',
		'department',
		array(
            'label' => 'Implementation Dates', 
            'value' => function ($data) {
                return "Start: $data->start_date | End: $data->end_date ";
            }),		
		// 'effort_capacity',
		// 'effort_invest',
		// 'effort_annual',
		// 'savings_once',
		// 'savings_annual',
		// 'savings_kpi',
		// 'provider',
		'doi',
	),
)); ?>

<h2>Related Usecases</h2>
<?php
$uc_dataProvider = new CActiveDataProvider('UsecasesImplementations', array(
	'criteria' => array(
		'condition' => 'implementations_id = '.$model->implementations_id,
	),
));

if (count($model->usecases) > 0) {
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'projects-grid',
        'type' => 'striped',
        'dataProvider' => $uc_dataProvider,
		'pager' => [
			'class' => 'bootstrap.widgets.TbPager',
			'htmlOptions' => ['class' => 'pagination-progrid'],
		],
        'columns' => array(
			array(
				'name' => 'Usecase Name',
				'value' => function($data) {
					echo CHtml::link($data->usecases->name, ['usecases/view','id' => $data->usecases_id]);
				},
			),
            array(
				'name' => 'Operation',
				'visible' => UserIdentity::hasRole(['digicoordinator']),
                'value' => function ($data) {
                    echo '<a class="delitem" href="#" targetid="' . $data->usecases_implementations_id . '"><i class="icon-trash"></i>';
                },
            ),
        ),
    ));
}?>

<?php
if (UserIdentity::hasRole(['digicoordinator'])):

	$impl = new UsecasesImplementations();
	$impl->implementations_id = $model->implementations_id;

	$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
		'id' => 'usecasesimplementation-form',
		'enableAjaxValidation' => false,
		'action' => Yii::app()->createUrl('implementations/createImplementation', array('id' => $model->implementations_id)), // <-- this is a custom action, as implemtnation creating shall be handled by ImplementationController
		'htmlOptions' => ['class' => 'form-inline'],
	));
	$opts = CHtml::listdata(Usecases::model()->findAll(), 'usecases_id', 'name');

	echo '<label>Add usecase from full list</label> ';
	echo $form->dropDownList($impl, 'usecases_id', $opts, ['class' => 'span4', 'style' => 'margin-bottom:0px;']);
	echo "&nbsp;";
	echo '<div class="btn-group">';
	$this->widget('bootstrap.widgets.TbButton', array(
		'buttonType' => 'submit',
		'label' => 'add',
		'htmlOptions' => ['class' => 'btn btn-progrid-primary'],
	));
	echo "</div>";
 	$this->endWidget(); 

    /* convert a list of models (usuall received from Modell::findAll or similar functions
     * to a string for use in typeahead array
     */
    function itemsToTypeahead($items)
    {
        $str = "'[";
        $sep = "";
        foreach ($items as $i => $item):
			$str.=$sep;
			// apply some cleaning to the names, as they can include forbitten characters
            $str.='"'.preg_replace('/[^A-Za-z0-9 ():\/\-\&]/','', $item->name).'"';
            $sep = ", ";
        endforeach;
        $str.="]'";
        return $str;
    }
?>

<div class="row">
	<div class="span9">
	<div class="form"> <!-- Search field -->
		<?php
			$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
				'id' => 'usecasesimplementation-form',
				'enableAjaxValidation' => false,
				'action' => Yii::app()->createUrl('implementations/createUsecaseByName', array('id' => $model->implementations_id)), // <-- this is a custom action, as implemtnation creating shall be handled by ImplementationController
				'htmlOptions' => ['class' => 'form-inline'],
			));
			// prepare the array with the Usecases names for autocompete (typeahead) search field
			$items = Usecases::model()->findAll();
			$str = itemsToTypeahead($items);
		?>
		<div class="input-append">
		<input name="usecases" id="usecases" type="text" class="span6" 
			data-provide="typeahead" data-items="8" autocomplete="off"
			data-source=<?php echo $str; ?> autofocus >
		</div>
		<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType' => 'submit',
			'label' => 'add',
			'htmlOptions' => ['class' => 'btn btn-progrid-primary'],
		));
		$this->endWidget(); ?>
	</div><!-- form -->
	</div>
</div> 
<?php

	// outline of algorithmic approach
	// get all digi use case ids
	$usecases = Usecases::model()->findAll('NOT scope LIKE "%Automation%"  ORDER BY digi_stage ASC');

	// list all usecases implemented for a given plant
	$uc_local = Implementations::model()->findAllByAttributes(['plants_id' => $model->plants_id]);
	// print_r(array_column($uc_local, 'name'));
	$id_list = [];
	foreach ($uc_local as $u) {
		$id_list = array_merge($id_list, array_column($u->usecases, 'usecases_id'));
	}
?>

<?php
// <h3>Alternative Interface</h3>
// List all usecases with an add button in a table with columns/rows of maturity level (1-6) and departments/programs.
// Moreover, when rending the button we can color code (or hide) the use-case specific add button by checking if
// <li>The usecase was already implemented for this plant</li>
// <li>The usecase is planned in another implemenation wave for this plant (then we might pull it to this wave) with a split button</li>
// <li>The usecase is applicable for this order processing type</li>
// <li>The requirements are fulfilled</li>
// This structure has similarities with the usecase matrix, giving similar logic as well as templates for implemenation.

// Here we go:
?>

<?php
$bins = ['primary' => [], 'implemented' => []];
// echo "Has: ".json_encode($id_list);
foreach ($usecases as $u) {
	$bin = 'primary';
	// we test each entry before rendering to fullfil one of the "skip" criteria
	// usecase already implemented for this plant 
	if (in_array($u->usecases_id, $id_list))
		$bin = 'implemented'; //continue;

	// prerequisition of usecases fulfilled?
	foreach ($u->source as $s) {
		if (!in_array($s->src_usecases_id, $id_list)) {
			// echo "Requires: $s->src_usecases_id but not implemented or planned";
			continue 2;
		}
	}
	$bins[$bin][] = CHtml::link(substr($u->name,0,29), '#', ['targetid' => $u->usecases_id,'class' => 'additem btn btn-progrid-primary btn-mini span2']);
}

// render
foreach ($bins as $key => $bin) {
	echo CHtml::tag('div', ['class' => 'spanx4 view'], $key.":<br>".implode(' ', $bin));
}
endif;
?>

<script>
// the script handles the click events of the add usecase links. We emulate a form submission 
// event by using yii's form input naming convention in sending in the 'data' field
jQuery(function($) {
    jQuery('body').on('click', 'a.additem', function() {
	  	if (true || confirm('Are you sure you want to add item '+this.attributes.targetid.value+' to this implementation?')) {
			var parent = this.parentElement.parentElement;
  		    jQuery.ajax({
				'type': 'POST',
				'data': {"UsecasesImplementations[usecases_id]": this.attributes.targetid.value},
				'url': '/index.php?r=implementations/createImplementation&id=' + <?php echo $model->implementations_id?>, //this.attributes.targetid.value,
				'cache': false,
				'success': function(html) {
					// remove the visual representation of the deleted elements (i.e. the row in the table)
					// parent.remove();
					// $('#divusecases').append(this.value);
					location.reload();
				},
				'error': function(jqXHR, status, errorThrown ) {
					alert("Error while adding element. " + status + " " + errorThrown);
				}
			});
	  		return false;
  		} else {
  			return false;
        }
	});
	// add event handler for deleting items
	jQuery('body').on('click', 'a.delitem', function() {
	  	if (confirm('Are you sure you want to delete this Usecase?')) {
			var parent = this.parentElement.parentElement;
  		    jQuery.ajax({
				'type': 'POST',
				'data': {'delete': true, 'id': this.attributes.targetid.value},
				'url': '/index.php?r=implementations/deleteImplementation',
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