<?php
/* @var $this ProjectsKpiController */
/* @var $model ProjectsKpi */

$this->breadcrumbs = array(
    'Project KPIs' => ['index'],
    $model->id => array('view', 'id' => $model->id),
    'Update',
);

$this->getMenu($model);
?>

<h1>Update Project KPI - #<?php echo $model->id; ?></h1>

<?php $this->renderPartial('_form', array('model' => $model));?>