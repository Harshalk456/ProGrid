<?php
// kpi is a sandbox to prepare editing of entries to the plants_kpi table
// as plant_kpi are historized, plant related standard values, we can prepare 
// input fields based upon an array of KPI ids

// the renderView() methods passes a couple of parameter into this view:
// $year    number of the year to be edited
// $plant   id of the plant to be edited
// $month   month of the kpi (0 if for yearly KPIs)
// $KPIs    id of the KPI to be edited
// $url     the url to call on updates on plant name and year

// @todo This view is subject to be refactored and integrated with the view batchSingleKpiByYear

echo CHtml::tag('h1', [], "Edit KPI for $plant->name | Epoch: $month/$year");
?>

<div class="form form-inline">
<?php 
    echo CHtml::beginForm();
    // we store the static data in hidden text-fields to submit them together with the form only once for all fields
    $years = range(2017, Pmp::currentYear);
    echo "Year:".CHtml::dropDownList('targets[year]', $year, array_combine($years, $years));
    echo CHtml::hiddenField("targets[month]", $month);
    echo " Plant: ".CHtml::dropDownList('targets[plants_id]', $plant->id, CHtml::listData(Plants::model()->findAll(),'id','name'));
    echo " ";

    // add a submit button 
    $this->widget('bootstrap.widgets.TbButton', array(
        'buttonType' => 'submit',
        'type' => 'primary',
        'label' => 'Update',
    )); ?>
<table class="table table-striped">
<thead><tr>
    <th>Name</td>
    <th>Old Value</td>
    <th>Data</td>
    <th>Description</td>
</tr></thead>
<tbody>
<?php
    // list all KPI (with huge pagination)
    $x = -1;
    foreach ($KPIs as $kpi_id) {
        $x++;
        $model = PlantKpi::model()->findByAttributes(array('kpi_id' => $kpi_id, 'year' => $year, 'plants_id' => $plant->id, 'month' => $month));
        if (!isset($model)) {
            $kpi = Kpi::model()->findByPk($kpi_id);
            if (!isset($kpi))
                continue;
            ?>
        <tr>
            <td>
                <?php echo CHtml::hiddenField("targets[kpi][$x][id]", 0); ?>
                <?php echo CHtml::hiddenField("targets[kpi][$x][kpi_id]", $kpi_id); ?>
                <?php echo CHtml::label($kpi->name." (".$kpi->category.")", "for"); ?>
            </td>
            <td>
                <?php echo $model->value ?? "N/A"; ?>
            </td>
            <td>
                <?php echo CHtml::textField("targets[kpi][$x][value]", "", 
                    ['class' => 'span2 colA','style' => 'text-align: right;']); ?>
            </td>
            <?php echo CHtml::tag('td',[], $kpi->description); ?>
            </tr>
            <?php continue;
        } ?>
        <tr>
            <td>
                <?php echo CHtml::hiddenField("targets[kpi][$x][id]", $model->id); ?>
                <?php echo CHtml::hiddenField("targets[kpi][$x][kpi_id]", $model->kpi_id); ?>
                <?php echo CHtml::label($model->kpi->name." (".$model->kpi->category.")","for"); ?>
            </td>
            <td>
                <?php echo $model->value ?? "N/A"; ?>
            </td>
            <td>
                <?php echo CHtml::textField("targets[kpi][$x][value]", sprintf("%.2f", $model->value), 
                    ['class' => 'span2 colA','style' => 'text-align: right;']); ?>
            </td>
            <?php echo CHtml::tag('td',[], $model->kpi->description); ?>
        </tr>
    <?php } ?>
    </table>
<br/>
<?php
	// add a submit button 
    $this->widget('bootstrap.widgets.TbButton', array(
		'buttonType' => 'submit',
		'type' => 'primary',
		'label' => 'Update',
	)); 
	echo CHtml::endForm(); 
?>    
</div><!-- form -->

<script>
  $('#targets_year').on('change', function() {
    var plant = $('#targets_plants_id')[0].value;
    // FIXME: we need to use relative URL here instead of absolute URL with localhost
    window.location.href = "<?php echo $url?>&plants_id="+plant+"&year="+this.value;
  });
  $('#targets_plants_id').on('change', function() {
    var year = $('#targets_year')[0].value;
    // FIXME: we need to use relative URL here instead of absolute URL with localhost
    window.location.href = "<?php echo $url;?>&plants_id="+this.value+"&year="+year;
  });  
</script>
