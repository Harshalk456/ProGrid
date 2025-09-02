<?php
// this is a view for batch updating one given target KPI for a given year. 
// It is expected that this KPI (identified through kpi_id) is a target (or similar KPIs) where
// aggregation through sum and drilldown to plants is meaningful.
// The view features a year and divison filter
//
/* @var $this PlantKpiController */
/* @var $kpi_id kpi for which the summary shall be computed */
/* @var $year for which the summary shall be computed and rendered */
?>

<table class="table table-striped">
    <thead>
        <tr>
            <td>Global (<?php echo $year;?>)</td>
            <?php 
                $allDivisions = Plants::getDivisions();
                foreach ($allDivisions as $division) 
                    echo CHtml::tag('td', ['width' => '16%'], $division); 
            ?>
        </tr>
    </thead>
    <tbody>
        <tr>
        <?php
            $sum = PlantKpi::getKpiAggregation('sum', $kpi_id, Plants::filterColumn("all", 'id'), $year);
            echo CHtml::tag('td', [], Yii::app()->format->Cur($sum));
            foreach ($allDivisions as $division) {
                $sum = PlantKpi::getKpiAggregation('sum', $kpi_id, Plants::filterColumn($division, 'id'), $year);
                echo CHtml::tag('td', [], Yii::app()->format->Cur($sum));
            }
        ?>
        </tr>
    </tbody>
</table>