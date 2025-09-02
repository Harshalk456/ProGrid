<?php
/* @var $this PlantsController */
/* @var $model Plants */

$this->breadcrumbs = array(
	'Plants' => ['index'],
	'KPI Overview',
);
?>
<div class="pull-right">
    Filter
    <?php 
        Pmp::createFilterButtons([
			'filter' => Plants::getDivisionsFilter(),
        ], ['filter' => $filter]);
    ?>
    </div>

    <h1>KPI Table on Staff</h1>

    <div class="overflow">
    <?php 
        function getKpi($kpi_id, $plants_id) {
            // get the lastest kpi from the database
            $item = PlantKpi::model()->findByAttributes(array('plants_id' => $plants_id, 'kpi_id' => $kpi_id));
            if (isset($item))
                return number_format($item->value, 2);
            else
                return '<span class="muted">N/A</span>';
        }
        $this->widget('bootstrap.widgets.TbGridView', array(
            'id' => 'plants-grid',
            'dataProvider' => $dataProvider,
            'type' => 'striped',
            'columns' => array(
                'name',
                'division.name:text:Division',
                // 'region',
                // 'country',
                array(
                    'name' => 'Total',
                    'value' => function($data) { echo getKpi(9, $data->id); },
                ),
                array(
                    'name' => 'Indirect Temp',
                    'value' => function($data) { echo getKpi(13, $data->id); },
                ),
                array(
                    'name' => 'Direct Temp',
                    'value' => function($data) { echo getKpi(14, $data->id); },
                ),
                array(
                    'name' => 'Direct',
                    'value' => function($data) { echo getKpi(17, $data->id); },
                ),
                array(
                    'name' => 'Indirect',
                    'value' => function($data) { echo getKpi(18, $data->id); },
                ),
                array(
                    'name' => 'Mgn & Admin',
                    'value' => function($data) { echo getKpi(30, $data->id); },
                ),
                array(
                    'name' => 'HSE',
                    'value' => function($data) { echo getKpi(32, $data->id); },
                ),
                array(
                    'name' => 'QC',
                    'value' => function($data) { echo getKpi(34, $data->id); },
                ),
                array(
                    'name' => 'Maintenance',
                    'value' => function($data) { echo getKpi(36, $data->id); },
                ),
                array(
                    'name' => 'Process Engineering',
                    'value' => function($data) { echo getKpi(38, $data->id); },
                ),
                array(
                    'name' => 'Production Planning',
                    'value' => function($data) { echo getKpi(40, $data->id); },
                ),
                array(
                    'name' => 'Procurement',
                    'value' => function($data) { echo getKpi(42, $data->id); },
                ),
            ),
        )); 
    ?>
    </div>
