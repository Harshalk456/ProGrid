<?php
/* @var $this PlantKpiController */
/* @var $kpis an array of PlantKpi */
/* @var $kpis an array of PlantKpi */

$this->breadcrumbs = [
	'Plants' => ['plants'],
	'Lean Dashboard' => ['plants/lean'],
	'Update',
];?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Upload Lean Audit Results</h1>

<div class="form">

<?php $form = $this->beginWidget('bootstrap.widgets.TbActiveForm',	[
	'id' => 'upload-form',
	'enableAjaxValidation' => false,
	'htmlOptions' => ['enctype' => 'multipart/form-data', 'class' => 'inline-form'],
]); ?>

	<div class="row-fluid">
		<div class="span4" style="background-color:#f5f5f5;" id="dropZone">
		<?php
			// upload field
			echo $form->labelEx($model, 'excelfile');
			echo $form->fileField($model, 'excelfile', ['class' => 'span12']);
			echo $form->error($model, 'excelfile');
			echo "Hint: <i>You can drag-and-drop a properly formatted Excel file with Audit results here</i>";
			?>
		</div>
		<div class="span4">
			<?php
			// plant selector
			echo $form->labelEx($model, 'plants_id');
			// add the auto-detect setting (value 0) to the plant list
			$plantList = [];
			$plantList['Select'] = [0 => 'Auto Detect from Filename'];
			$plantList['Plants'] = Plants::filterColumn('all', 'name', [Plants::plant]);
			echo $form->dropDownList($model, 'plants_id', $plantList, ['class' => 'span12']); 
			echo $form->error($model, 'plants_id');
			?>
		</div>
		<div class="span4">
			<?php
			echo $form->labelEx($model, 'year');
			echo $form->textField($model, 'year', ['class' => 'span12']);
			echo $form->error($model, 'year');
			?>
		</div>
	</div>

	<div class="form-actions">
		<?php $this->widget('bootstrap.widgets.TbButton', [
			'buttonType' => 'submit',
			'type' => count($kpis ?? []) > 0 ? 'disabled' : 'primary',
			'label' => 'Analyse',
		]); ?>
	</div>

<?php $this->endWidget(); ?>

<div class="form form-inline">
	<?php $form = $this->beginWidget('bootstrap.widgets.TbActiveForm',	[
	'id' => 'kpi-form',
	'enableAjaxValidation' => false,
	'action' => ['/plantKpi/uploadLean'],
]); ?>

	<?php if (isset($cover)) echo "Received Lean Scores for plant <b>".$cover['Location']."</b>"; ?>
	<table class="table table-striped">
		<thead>
		<tr>
			<td>ID</td>
			<td>Score/KPI</td>
			<td>Plant</td>
			<td>year</td>
			<!-- <td>month</td> -->
			<td>Score from Excel</td>
			<td>Existing Score in Database</td>
		</tr></thead>
		<tbody>
	<?php
		foreach ($kpis ?? [] as $id => $kpi) {
			echo "<tr>";
			echo CHtml::tag('td', [], $kpi->id);
			echo CHtml::tag('td', [], $kpi->kpi->name);
			echo CHtml::tag('td', [], $kpi->plants->name);
			echo CHtml::tag('td', [], $kpi->year);
			// add the records as hidden fields
			echo CHtml::hiddenField("kpi[$id][id]", $kpi->id);
			echo CHtml::hiddenField("kpi[$id][kpi_id]", $kpi->kpi_id);
			echo CHtml::hiddenField("kpi[$id][plants_id]", $kpi->plants_id);
			echo CHtml::hiddenField("kpi[$id][year]", $kpi->year);
			echo CHtml::hiddenField("kpi[$id][month]", $kpi->month);
			echo CHtml::tag('td', [], CHtml::textField("kpi[$id][value]", $kpi->value));
			$kpi_old = PlantKpi::model()->findByAttributes(['kpi_id' => $kpi->kpi_id, 'year' => $kpi->year, 'month' => 0, 'plants_id' => $kpi->plants_id]);
			if ($kpi_old) {
				if ($kpi_old->value == $kpi->value)
					$class = "label label-success";
				else
					$class = "label label-warning";
				echo CHtml::tag('td', [], CHtml::tag('span', ['class' => $class], "$kpi_old->value"));
			} else
				echo CHtml::tag('td', [], "-");
			echo "</tr>".PHP_EOL;
		}
	?>
	</tbody></table>
	<br/>
	<?php
		// add a submit button 
		$this->widget('bootstrap.widgets.TbButton', [
			'buttonType' => 'submit',
			'type' => count($kpis ?? []) > 0 ? 'primary' : 'disabled',
			'label' => 'Update',
		]); 
		$this->endWidget(); 
	?>    
</div><!-- form -->

<div>
	<h2>Additional Information extracted from Lean Audit Sheet</h2>
	<pre><?php print_r($cover); ?></pre>
</div>
<script>
	// this script provides drag-and-drop function to select the file
    var dropZone = document.getElementById('dropZone');

    // Optional. Show the copy icon when dragging over. Seems to only work for chrome.
    dropZone.addEventListener('dragover', function(e) {
        e.stopPropagation();
        e.preventDefault();
        e.dataTransfer.dropEffect = 'copy';
    });

    // Get file data on drop
    dropZone.addEventListener('drop', function(e) {
        e.stopPropagation();
        e.preventDefault();
        var files = e.dataTransfer.files; // Array of all files
        for (var i=0, file; file=files[i]; i++) {
			// console.log(file);
			LeanAuditForm_excelfile.files = files;
		}
	});
</script>

<div class="row-fluid">
	<div class="span4">
		<h3>Number of Audit Results per year in Database</h1>
	<?php 
	$results = PlantKpi::getKpiAggregationGroup('count', [Kpi::lean_score], null, range(2018, Pmp::currentYear), 0, "year", 0);
	echo Pmp::keyValueTable($results, "Years", "Number of Audit Records");

	echo '</div>';
	echo '<div class="span4">';
	echo "<h3>Available Audit Results for current year</h3>\n";
	// get a list of all active plants
	$sites = Plants::filterColumn("all", 'name', Plants::plant);
	$results = PlantKpi::model()->findAllByAttributes(['kpi_id' => Kpi::lean_score, 'year' => Pmp::currentYear]);
	foreach ($results as $pk) {
		echo $pk->plants->name.", ";
		// drop the elements for which we have lean audit results
		unset($sites[$pk->plants_id]);
	}
	echo '</div>';
	
	// show the names of plants without audit scores for this year
	echo '<div class="span4">';
	echo "<h3>Missing Audit for current year</h3>\n";
	echo implode(", ", $sites);
	?>
	</div>
</div>