<?php
/* @var $this ProjectsController */
/* @var $model Projects */

$this->breadcrumbs = array(
    'Projects' => ['index'],
    'Manage',
);

$this->getMenu();
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Manage Projects</h1>

<p>
    You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
    or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php
    $this->widget('CopyButton', [
        'buttonClass' => 'manage_projects btn-progrid-primary',
        'displayPrompt' => true,
    ]);

    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'projects-grid',
        'dataProvider' => $model->search(),
        'type' => 'striped',
        'filter' => $model,
        'pager' => array( // customize the pager control
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
            'displayFirstAndLast' => true,
        ),
        'columns' => array(
            array(
                'class' => 'bootstrap.widgets.TbButtonColumn',
                'template' => '{view} {update}',
            ),
            'plant.name',
            'name',
            'projectsTypes.name:text:Type',
            array(
                'name' => 'Tag',
                'value' => function($data) { echo implode('; ', array_column($data->tags, 'tag')); },
                'filter' => CHtml::activeTextField($model, 'tag_search'),
            ),
            'change_date',
            'start_date',
            'doi',
        ),
    ));
?>
