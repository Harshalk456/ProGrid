<?php
/* @var $this PlantKpiController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Plant KPIs' => ['index'],
	'Generator',
];

$this->menu = [
	['label' => 'Create Plant KPI', 'url' => ['create']],
	['label' => 'Manage Plant KPI', 'url' => ['admin']],
];

// we explicitly maintain a list (here or elsewhere) which KPIs can be created through the web interface
$generator_kpi = [Kpi::saving_target, Kpi::savings_achievement, Kpi::cogs_target, Kpi::cogs_achievement];
$options = CHtml::listData(Kpi::model()->findAllByAttributes(['id' => $generator_kpi]), 'id', 'name');
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Plant KPI Generator</h1>

<p><b>What do you want to generate?</b></p>
<form method="POST">
    <?php echo " KPI: ".CHtml::dropDownList('kpi_id', $_POST['kpi_id'] ?? 0, $options, ['class' => 'span4']); ?><br>

    <?php echo " Year: ".CHtml::dropDownList('year', $_POST['year'] ?? Pmp::currentYear, array_combine(range(2020, 2030),range(2020, 2030)), [
        'class' => 'span4',
        ]); ?><br>

    <?php 
        $plantlist = Plants::listFilter();
        array_splice($plantlist, 1, 0, "allprod");
        echo "Plants: ".CHtml::dropDownList('filter', $_POST['filter'] ?? "all", array_combine($plantlist, $plantlist), ['class' => 'span4']); 
    ?><br>

    <?php echo " Default Value: ".CHtml::textField('defaultValue', $_POST['defaultValue'] ?? 0); ?><br>
    <?php echo " ".CHtml::radioButtonList('execute', $_POST['execute'] ?? 0, 
        ['0' => 'Simulate', '1' => 'Execute'], ['separator' => ' ']); ?><br>

    <button type="submit" class="btn btn-primary">Run</button>
</form>

<?php 
    if (count($_POST) > 0) {
        echo CHtml::tag('h2', [],  'Analyzing the current settings');
        echo CHtml::openTag('pre');
        // load matching KPI from the database
        $kpi = PlantKpi::model()->findAllByAttributes([
            'kpi_id' => $_POST['kpi_id'],
            'year' => $_POST['year'],
            'month' => 0,
        ]);
        $plants = Plants::filterColumn($_POST['filter'], 'name', Plants::plant);
        echo "All plants matching quantor (".count($plants)."): ";
        echo implode(", ", $plants);
        echo "\n";
        
        echo "Number of KPI entries in database: ".count($kpi)."\n";
        foreach ($kpi as $v) {
            echo $v->plants->name." : $v->year | $v->value (id:$v->id)\n";
        }
        foreach ($this->messages as $msg) {
            echo CHtml::tag('li', [], $msg);
        }
        echo CHtml::closeTag('pre');

    }
?>
