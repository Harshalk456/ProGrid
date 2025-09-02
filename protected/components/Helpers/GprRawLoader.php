<?php

/**
 * This is the baseline implemenation to load GPR related KPIs from the Gprraw database model. 
 * Although the usecase and function is highly related to the GprLoader, the RawLoader follows
 * a different data path, using a database table as source rather than a set of json or xlsx files
 */
class GprRawLoader {

    // use the rawgpr data model/database table to compute the sum of all KPIs on a certain level
    // this function is used internally to extract KPIs from the rawgpr table rather than 
    // loading the data into a json structure first.
    private static function getKpi($year, $L2ID, $kpi, $VType='actual', $layer=4, $aggregator='sum') {
        if (!in_array($aggregator, ['sum','min','max']))
            return null;
        // we need to use the models command builder as enforce reference to the model's database connection
        $criteria = new CDbCriteria(array(
            'select' => "$aggregator(value) as valuesum",		// put the aggregation function and mapped variable names here
            'condition'=>
                'year='.$year.
                ' AND VType="'.$VType.'"'. 
                ' AND layer='.$layer.
                ' AND `layerid` regexp "^'.$L2ID.'"'.
                // ' AND `dirindir`="Dir"'.
                ' AND kpi="'.$kpi.'"',
        ));

        // we need to use the models command builder as enforce reference to the model's database connection
        // *** Consider using queryScalar() instead of queryAll as we only need on number in this setting
        $rows = Gprraw::model()->commandBuilder->createFindCommand(Gprraw::model()->tableSchema, $criteria)->queryAll();
        if ($rows)
            return $rows[0]['valuesum'];
        else
            return null;
    }
    
    /**
     * This function batch processes kpis stored in the rawgpr database to compute PlantKpi in ProGrid style.
     * 
     * @todo The function is set to private while under development. Change to public after successful testing
     */
    private static function rawgprReader($year, $selector='all') {

        $ids = Plants::filterColumn($selector, 'id');
        $plants = Plants::model()->active()->findAllByAttributes(['id' => $ids]);
        echo count($plants);

        // define as array how to map raw gpr data to ProGrid PlantKpi
        $mapping = [
            ['kpi' => 'KFPHe_Book', 'kpi_id' => 139, 'layer' => 4, 'VType' => 'actual', 'aggregator' => 'sum'],
            // ['kpi' => 'KFPHe_Book', 'kpi_id' => 138, 'layer' => 4, 'VType' => 'Budget', 'aggregator' => 'sum'],
        ];

        foreach ($plants as $plant) {
            foreach ($mapping as $m) {
                $kpi_value = self::getKpi($year, $plant->L2ID, $m['kpi'], $m['VType'], $m['layer'], $m['aggregator'] ?? 'sum');
                echo $kpi_value." ";
            }
        }
    }
               
}
