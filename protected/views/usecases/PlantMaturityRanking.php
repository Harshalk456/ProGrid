<?php
/* @var $this UsecasesController */
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Plant Maturity Rating</h1>

F - Finished | A - Applicable | P - Progress | 0..6 - Digital Maturity Level | A - Automation
<?php
// We want to the following evaluation per plant as measure for digitalziation progress
// - number of implemented digi usecases per stage in relation to number of applicable usecases
// - number of implemented digi usecases per department group related to all usecases in this segment

// first, we draft the determination of progress KPI. In a second step, we create functions in the
// model classes to encapsulate the KPI determination.
// 
// Concept for KPIs
// - compute for every plan 

$plants = Plants::model()->findAll(Plants::filter("all", Plants::plant));
$table = [];
foreach ($plants as $plant) {
    $line = [];
    $line['id'] = "$plant->id";  
    // $line['division'] = "$plant->divisionname";  
    $line['name'] = "$plant->name";  
    // $line['type'] = "$plant->order_type";
    // determine the plant type cto, eto, projects
    $scope = "none";
    if ($plant->order_type == "CTO" || $plant->order_type == "CTO/ETO")
        $scope = "CTO";
    if ($plant->order_type == "ETO")
        $scope = "ETO";
    if ($plant->order_type == "ETO/Project")
        $scope = "ETO";
    if ($plant->order_type == "Project")
        $scope = "Projects";
    // get all usecases that are applicable on given stage and order type
    foreach (['0','1','2','3','4','5','6','A'] as $levels) {
        $uc = Usecases::model()->findAll("digi_stage=\"$levels\" AND scope LIKE \"%$scope%\"");
        $uc_stage_ids = array_column($uc, 'usecases_id');

        // get all implementations for the plant
        $implementations = Implementations::model()->findAllByAttributes(['plants_id' => $plant->id]);
        $implementations_ids = array_column($implementations, 'implementations_id');
        $usecases = UsecasesImplementations::model()->findAllByAttributes(['implementations_id' => $implementations_ids,'usecases_id' => $uc_stage_ids]);
        $line["F$levels"] = count($usecases);
        $line["A$levels"] = count($uc);
        // compute the progress KPI
        // - progress in percent on each maturity level as well as for automation and sustainablility
        if (count($uc) == 0) {
            $line["P$levels"] = "N/A";
        }
        else {
            $line["P$levels"] = number_format(count($usecases)/count($uc)*100,1)."%";
        }
    }
    $table[] = $line;

}
?>

<?php
    $this->widget('bootstrap.widgets.TbGridView', ['dataProvider' => new CArrayDataProvider($table, ['pagination' => false])]);
?>