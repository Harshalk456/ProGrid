<?php
/* @var $this PlantsController */

?>


<div class="pull-right">
	Filter
	<?php
	$unit = $_GET['unit'] ?? 'division';	// can also be 'BU'
	Pmp::createFilterButtons([
		'unit' => ['division', 'BU', 'tag'],
	], ['unit' => $unit]);?>
</div>
<h1>Projects by Types (Programs) <small>Summary (L1)</small></h1>

<?php
// we explicitly define which saving views are listed as tables
$this->renderPartial('_savingsByType', ['unit' => $unit, 'project_types' => range(1, 7), 'title' => 'All Programs', 'target_kpi' => null]);
$this->renderPartial('_savingsByType', ['unit' => $unit, 'project_types' => [1,2,3,4], 'title' => 'Factory of the Future (total)', 'target_kpi' => Kpi::saving_target]);
$this->renderPartial('_savingsByType', ['unit' => $unit, 'project_types' => [1,], 'title' => 'FoF Productivity', 'target_kpi' => Kpi::saving_target]);
$this->renderPartial('_savingsByType', ['unit' => $unit, 'project_types' => [2,3,4], 'title' => 'Rest FoF', 'target_kpi' => Kpi::fof_target]);
// $this->renderPartial('_savingsByType', ['unit' => $unit, 'project_types' => [5], 'title' => 'Supply Chain', 'target_kpi' => null]);
// $this->renderPartial('_savingsByType', ['unit' => $unit, 'project_types' => [6], 'title' => 'Engineering Excellence', 'target_kpi' => null]);
// $this->renderPartial('_savingsByType', ['unit' => $unit, 'project_types' => [7], 'title' => 'Cost Center Reduction', 'target_kpi' => null]);
