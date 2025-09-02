<?php
/**
 * This function returns an array used as column in a TbGridView to render an inline
 * form for a PlantKpi instance where the table allows editing KPI values with
 * rows for each plants and columns listing either different kpi, years, or month
 */
function (string $name, $plantkpi, $cssValueColumn) {
    return array(
        'name' => $name,
        'value' => function($data) {  // data is a plant
            extract($data);
            echo CHtml::textField("plantskpi[$id][value]", sprintf("%.2f", $data['value']), ['class' => "span2 $cssValueColumn", 'style' => 'text-align: right;']); 
            echo CHtml::hiddenField("plantskpi[$id][month]", $plantkpi->month);
            echo CHtml::hiddenField("plantskpi[$id][year]", $plantkpi->year);
            echo CHtml::hiddenField("plantskpi[$id][kpi_id]", $$plantkpi->kpi_id);
            echo CHtml::hiddenField("plantskpi[$id][plants_id]", $plantkpi->plants_id);
        },
        'htmlOptions' => array( 'style' => 'text-align: right; vertical-align:middle' ),
    );
}
?>