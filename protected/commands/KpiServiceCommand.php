<?php

class KpiServiceCommand extends CConsoleCommand
{
    /**
     * Trigger a recompute of the site assessment scores using the respecitve service
     */
    public function actionComputeKpis()
    {
        $s = new PlantKpiService;
        $s->computeAssessmentKpi();
    }

    public function actionDeleteKpis($force = false)
    {
        $s = new PlantKpiService;
        if ($force == true)
            $s->deleteAssessmentKpi();
        else {
            echo "This function will delete all computed assessment KPIs from the database. Set the flag force to true to prevent misuse.\n";
        }
    }
    
    /**
     * This helper functions creates entries in the plantKpi table. The function
     * can be used to bulk insert empty values into the plantsKpi table which can
     * be updated in ProGrid with plantKpi-batch update functions
     * The function generate only new entries. Existing entries are not overwritten.
     * @param kpi_id the id to be generated
     * @param $year the value of the year entry
     * @param value (default to 0) the default value to be generated
     * @param selector a string forwarded to Plants::filter() to determine which plants are affeted. defaults to "all"
     */
    public function actionKpiGenerator($kpi_id, $year, $value=0, string $selector="all") {
        // create entries for all plants in the selector (currently 'all')
        foreach (Plants::filterColumn($selector, 'id', Plants::plant) as $plants_id) {
            if (PlantKpi::model()->findByAttributes(['year' => $year, 'plants_id' => $plants_id, 'kpi_id' => $kpi_id])) {
                echo "Warning: Skipping entry for plant $plants_id, kpi_id $kpi_id in year $year as it already exists\n";
                continue;
            }

            $pkpi = new PlantKpi();
            $pkpi->plants_id = $plants_id;
            $pkpi->kpi_id = $kpi_id;
            $pkpi->year = $year;
            $pkpi->month = 0;
            $pkpi->value = 0;
            $pkpi->save();
        }
    }


}
?>