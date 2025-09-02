<?php
/* @var $this KpiController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
	'KPIs' => ['Kpi/index'],
	'Overview',
);

?>

<h1><?php echo Pmp::getModelIconImg($this); ?> KPI Overview</h1>

<div class="pull-right">
<?php
    // extract a list of all categories from the data model
    $categories = CHtml::listData(Kpi::model()->findAll(array(
        'distinct' => true,	// remove double entries from the list
    )), 'category', 'category');

    echo "Filter for ";

    Pmp::createFilterButtons([
        'category' => $categories,
    ], ['category' => ''], true);
?>
</div>

<div class="form"> <!-- Search field -->
	<?php echo CHtml::beginForm(); 
		// prepare the items to be used in the typeahead
        $str = json_encode(array_keys(CHtml::listData(Kpi::model()->findAll(), 'name', 'name')));
	?>
	<div class="input-append">
    KPI 
	<input name="item" id="item" type="text" class="span4" style="margin: 0 auto;" 
        data-provide="typeahead" data-items="8" autocomplete="off"
		data-source=<?php echo "'$str'"; ?> >
	<?php $this->widget('bootstrap.widgets.TbButton', array(
		'buttonType' => 'submit',
		'label' => 'Suchen',
        'htmlOptions' => ['class' => 'btn btn-progrid-search'],
	)); ?>
	</div>
	<?php echo CHtml::endForm(); ?>    
</div><!-- form -->

<?php
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'kpi-grid',
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'pager' => array(
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
            'displayFirstAndLast' => true,
        ),
        'columns' => array(
            array(
                'name' => 'id',
                'type' => 'raw',
                'value' => function($data) { return CHtml::link($data->id, ['kpi/view','id' => $data->id]); },
            ),
            'shortname',
            'name',
            'category',
            'unit',
            array(
                'name' => '# Entries',
                'value' => function($data) { echo PlantKpi::model()->countByAttributes(array('kpi_id' => $data->id)); }
            ),
            array(
                'name' => 'Newest entry',
                'value' => function($data) { //echo PlantKpi::model()->findAll(['criteria => ']array('kpi_id' => $data->id)); 
                    $res = PlantKpi::model()->findAll(array(
                        'condition' => "kpi_id = $data->id", //$this->filter." AND $pk > ".$this->item->$pk,
                        'order' => "year ASC",
                        'limit' => 1));
                    if (count($res)>0)
                        echo $res[0]->year." - ";
                    $res = PlantKpi::model()->findAll(array(
                        'condition' => "kpi_id = $data->id", //$this->filter." AND $pk > ".$this->item->$pk,
                        'order' => "year DESC",
                        'limit' => 1));
                    if (count($res)>0)
                        echo $res[0]->year;
                
                }
            )
        ),
    )); 
?>