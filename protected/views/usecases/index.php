<?php
/* @var $this UsecasesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'Usecases',
);

$this->getMenu();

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
		$str.='"'.preg_replace('/[^A-Za-z0-9 ()]/','', $item->name).'"';
		$sep = ", ";
	endforeach;
	$str.="]'";
	return $str;
}
?>

<div class="row">
	<div class="span3">
		<h1><?php echo Pmp::getModelIconImg($this); ?> Usecases</h1>
	</div>
	<div class="pull-right">
		<div class="form"> <!-- Search field -->
			<?php
				$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
					'id' => 'usecases-form',
					'enableAjaxValidation' => false,
					'action' => Yii::app()->createUrl('usecases/index'), // <-- this is a custom action, as implemtnation creating shall be handled by ImplementationController
					'htmlOptions' => ['class' => 'form-inline'],
				));
				// prepare the array with the Usecases names for autocompete (typeahead) search field
				$items = Usecases::model()->findAll();
				$str = itemsToTypeahead($items);
			?>
			<input name="usecases" id="usecases" type="text" class="span4" 
				data-provide="typeahead" data-items="8" autocomplete="off"
				data-source=<?php echo $str; ?> ></input>
			<?php $this->widget('bootstrap.widgets.TbButton', array(
				'buttonType' => 'submit',
				'label' => 'search',
				'htmlOptions' => ['class' => 'btn btn-progrid-search'],
			));?>
			<?php $this->endWidget(); ?>
		</div><!-- form -->
	</div>
</div> 

<?php $this->widget('bootstrap.widgets.TbListView', array(
	'dataProvider' => $dataProvider,
		'itemView' => '_view',
		'pager' => [
			'class' => 'bootstrap.widgets.TbPager',
			'htmlOptions' => ['class' => 'pagination-progrid'],
			'displayFirstAndLast' => true,
		],
)); ?>