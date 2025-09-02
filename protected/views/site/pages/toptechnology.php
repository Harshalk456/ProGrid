<h1>Technologies TOP 10</h1>

<?php
// prepare the analysis
// query the KPI from the database
$year = 2024;

$hoursByPlant = PlantKpi::getKpiAggregationGroup('sum', 139, null, 2023, 0, "plants");
$shareMachiningByPlant = PlantKpi::getKpiAggregationGroup('sum', 222, null, $year, 0, "plants");
$shareAssemblyByPlant = PlantKpi::getKpiAggregationGroup('sum', 223, null, $year, 0, "plants");
$shareWeldingByPlant = PlantKpi::getKpiAggregationGroup('sum', 224, null, $year, 0, "plants");
$shareSheetmetalByPlant = PlantKpi::getKpiAggregationGroup('sum', 225, null, $year, 0, "plants");
$shareTestingByPlant = PlantKpi::getKpiAggregationGroup('sum', 226, null, $year, 0, "plants");
$shareWarehousingByPlant = PlantKpi::getKpiAggregationGroup('sum', 227, null, $year, 0, "plants");
// get all plant names for proper tagging
$plants = Plants::filterColumn('all', 'name');

// sort plants by size
arsort($hoursByPlant);

$topBookedHours = [];
$topMachining = [];
$topAssembly = [];
$topWelding = [];
$topSheetmetal = [];
$topTestingg = [];
$topWarehousing = [];

foreach ($hoursByPlant as $id => $hours) {
    if ($id == "")
        continue;
    // lookup fration 
    $machine_fraction = $shareMachiningByPlant[$id] ?? 0;
    $assembly_fraction = $shareAssemblyByPlant[$id] ?? 0;
    $welding_fraction = $shareWeldingByPlant[$id] ?? 0;
    $sheetmetal_fraction = $shareSheetmetalByPlant[$id] ?? 0;
    $testing_fraction = $shareTestingByPlant[$id] ?? 0;
    $warehousing_fraction = $shareWarehousingByPlant[$id] ?? 0;


    $topBookedHours[$plants[$id]] = $hours;
    $topMachining[$plants[$id]] = $hours * $machine_fraction;
    $topAssembly[$plants[$id]] = $hours * $assembly_fraction;
    $topWelding[$plants[$id]] = $hours * $welding_fraction;
    $topSheetmetal[$plants[$id]] = $hours * $sheetmetal_fraction;
    $topTesting[$plants[$id]] = $hours * $testing_fraction;
    $topWarehousing[$plants[$id]] = $hours * $warehousing_fraction;
}

// sort for top ten
arsort($topBookedHours);
arsort($topMachining);
arsort($topAssembly);
arsort($topWelding);
arsort($topSheetmetal);
arsort($topTesting);
arsort($topWarehousing);
?>

<div class="row-fluid">
    <div class="span3">
        <p>Show a ranking of the top 10 sites per technology grouped by </p>
        <li>List Booked Hours by plants</li>
        <li>estimated  machining hours</li>
        <li>estimated  assembly hours</li>
        <li>estimated  welding hours</li>
        <li>estimated  sheet metal hours</li>
        <li>estimated  testing hours</li>
        <li>estimated  warehousing hours</li>
        Methodology: The number are estimates based on the booked hours of year 2023 and the estimated share of hours as determined during the master data update 2024. Do not use these number of business case conciderations before double ckecking.
    </div>
    <div class="span3">
        <?php echo Pmp::keyValueTable(array_splice($topBookedHours,0,10), "Plant", "Booked Hours"); ?>
    </div>
    <div class="span3">
        <?php echo Pmp::keyValueTable(array_splice($topMachining,0,10), "Plant", "Machining Hours"); ?>
    </div>
    <div class="span3">
        <?php echo Pmp::keyValueTable(array_splice($topAssembly,0,10), "Plant", "Assembly Hours"); ?>
    </div>
</div>
<div class="row-fluid">
    <div class="span3">
        <?php echo Pmp::keyValueTable(array_splice($topWelding,0,10), "Plant", "Welding Hours"); ?>
    </div>
    <div class="span3">
        <?php echo Pmp::keyValueTable(array_splice($topSheetmetal,0,10), "Plant", "Sheet Metal Hours"); ?>
    </div>
    <div class="span3">
        <?php echo Pmp::keyValueTable(array_splice($topTesting,0,10), "Plant", "Testing Hours"); ?>
    </div>
    <div class="span3">
        <?php echo Pmp::keyValueTable(array_splice($topWarehousing,0,10), "Plant", "Warehousing Hours"); ?>
    </div>
</div>
