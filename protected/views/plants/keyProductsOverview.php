<?php
/* @var $this UsecasesController */
/* @var $model Usecases */
?>
<div class="row">
    <div class="span6"><h1><?php echo Pmp::getModelIconImg($this); ?> Product Overview</h1></div>
        <div class="pull-right">
            <?php 
                $division = $_GET['division'] ?? "all";
                $purpose = $_GET['purpose'] ?? "MPS";
                Pmp::createFilterButtons([
                    'division' => Plants::getDivisionsFilter(),
                    'purpose' => ['MPS', 'SPS'],
                ], ['division' => $division, 'purpose' => $purpose]);
            ?>
        </div>
</div>

<div style="overflow-y: auto">
<?php
    // get the data; @todo: move that code into the controller  
    $criteria = Plants::filter($division, Plants::plant);
    $criteria->addCondition('parent_plants_id != 98');
    if ($purpose == 'SPS')
        $criteria->addCondition('purpose NOT LIKE "MPS"');
    $plants = Plants::model()->findAll($criteria);

    $dataProvider = new CActiveDataProvider('Plants', ['criteria' => $criteria, 'pagination' => ['pageSize' => 100]]);


    $this->widget('bootstrap.widgets.TbGridView', [
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            'name',
            'divisionName',
            [
                'name' => 'Product',
                'type' => 'raw',
                'value' => function($data) {
                    return PlantStrategicFactors::namedSfValue(4, $data->id);
                }
            ],
            [
                'name' => 'Product',
                'type' => 'raw',
                'value' => function($data) {
                    return PlantStrategicFactors::namedSfValue(5, $data->id);
                }
            ],
            [
                'name' => 'Product',
                'type' => 'raw',
                'value' => function($data) {
                    return PlantStrategicFactors::namedSfValue(6, $data->id);
                }
            ],
        ],
    ]);
?>
</div>