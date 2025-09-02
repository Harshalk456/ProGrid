<?php
?>
    <h1>All Sites Overview</h1>
   <p><i> prototype with inline query based upon Bain-FIS main view. </i></p>

    <?php 
        $year = 2019;
    ?>

    <h2>Six Main KPIs</h2>
        <ul>
            <li>plants: <?php echo Plants::model()->active()->count(); ?> </li>
            <li>Revenue: <?php echo PlantKpi::getKpiSum(array('year' => $year, 'month' => 0, 'kpi_id' => 28)); ?> </li>
            <li>Volume: ??  </li>
            <li>FTE: <?php echo PlantKpi::getKpiSum(array('year' => $year, 'month' => 0, 'kpi_id' => 9)); ?> </li>
            <li>COGS: <?php echo PlantKpi::getKpiSum(array('year' => $year,  'month' => 0, 'kpi_id' => 1)); ?> </li>
            <li>Capacity <?php echo PlantKpi::getKpiSum(['year' => $year,  'month' => 0, 'kpi_id' => '']); ?> </li>
            <li>EBIT <?php echo PlantKpi::getKpiSum(array('year' => $year,  'month' => 0, 'kpi_id' => 29)); ?> </li>
        </ul>

    <h2>Filtering by</h2>
        <ul>
            <li>division   </li>
            <li>region </li>
            <li>country    </li>
            <li>year   </li>
            <li>month  </li>
            <li>KPI computation (?)    </li>
        </ul>
