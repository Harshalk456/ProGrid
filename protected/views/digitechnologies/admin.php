<?php
/* @var $this DigitechnologiesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
    'Digi Technologies' => ['index'],
    'Manage',
);

$this->menu = array(
    array('label' => 'List Digi Technologies', 'url' => ['index']),
    array('label' => 'Create Digi Technology', 'url' => ['create']),
);?>

<h1>Manage Digi Technologies</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'digitechnologies-grid',
    'dataProvider' => $model->search(),
    'type' => 'striped',
    'filter' => $model,
    'pager' => array(
        'class' => 'bootstrap.widgets.TbPager',
        'displayFirstAndLast' => true,
    ),
    'columns' => array(
        'digitechnologies_id',
        'name',
        'description',
        'data_url',
        'category',
        'provider',
        array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
        ),
    ),
));?>
