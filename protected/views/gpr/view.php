<?php
/* @var $this GprController */
/* @var $data nested array with data to be rendered  */

$this->breadcrumbs = [
	'GPR' => ['index'],
	'View',
];
?>

<div class="pull-right">
	Views
	<?php 
		$this->widget('bootstrap.widgets.TbButtonGroup', array(
			'size' => 'small', // null, 'large', 'small' or 'mini'
			'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
			'htmlOptions' => ['class' => 'filter-btn'],
			'buttons' => $this->getButtons(),
		));

	?>
</div>

<?php
// render the data provider
$adp = new CArrayDataProvider($data);
$this->widget('bootstrap.widgets.TbGridView', ['dataProvider' => $adp]);  
?>