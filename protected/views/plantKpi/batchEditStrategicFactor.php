<?php
// sf is a sandbox to prepare editing of entries to the plants_strategic_fators table
// as plants_strategic_fators are historized, plant related standard values, we can prepare
// input fields based upon an array of SF ids

// the renderView() methods passes a couple of parameter into this view:
// $year    number of the year to be edited
// $plant   id of the plant to be edited
// $month   month of the SF (0 if for yearly SFs)
// $SFs    id of the SF to be edited
// $url     the url to call on updates on plant name and year

echo CHtml::tag('h1', [], "Edit Strategic Factors for $plant->name | Epoch: $month/$year");
?>

<div class="form form-inline">
<?php
echo CHtml::beginForm();
// we store the static data in hidden text-fields to submit them together with the form

$years = range(2017, Pmp::currentYear+1);

echo "Year:" . CHtml::dropDownList('targets[year]', $year, array_combine($years, $years));
echo CHtml::hiddenField("targets[month]", $month);
// echo CHtml::hiddenField("targets[plants_id]", $plant->id);
echo "Plant:" . CHtml::dropDownList('targets[plant_id]', $plant->id, CHtml::listData(Plants::model()->findAll(), 'id', 'name'));
echo "<br>";
// add a submit button
$this->widget('bootstrap.widgets.TbButton', array(
    'buttonType' => 'submit',
    'type' => 'primary',
    'label' => 'Update',
));
// list all strategic factors (with huge pagination)
$x = -1;
foreach ($SFs as $sf_id) {
    $x++;
    $model = PlantStrategicFactors::model()->findByAttributes(array('strategic_factor_id' => $sf_id, 'year' => $year, 'plant_id' => $plant->id, 'month' => $month));

    if (!isset($model)) {
        $sf = StrategicFactors::model()->findByPk($sf_id);

        if (!isset($sf)) {
            continue;
        }?>
            <div class="row-fluid">
                <div class="span10">
                    <?php echo CHtml::hiddenField("targets[sf][$x][plant_strategic_factor_id]", 0); ?>
                    <?php echo CHtml::hiddenField("targets[sf][$x][strategic_factor_id]", $sf_id); ?>
                    <?php echo CHtml::label($sf->name . " (" . $sf->category . ")", "for"); ?>
                    <?php echo CHtml::textField("targets[sf][$x][value]", "", ['class' => 'span12']); ?>
                    <?php echo CHtml::tag('span', [], '<b>Desc:</b> ' . $sf->description, ""); ?>
                </div>
            </div>
            <?php continue;
    }?>
        <div class="row-fluid">
            <div class="span10">
                <?php echo CHtml::hiddenField("targets[sf][$x][plant_strategic_factor_id]", $model->plant_strategic_factor_id); ?>
                <?php echo CHtml::hiddenField("targets[sf][$x][strategic_factor_id]", $model->strategic_factor_id); ?>
                <?php echo CHtml::label($model->strategicFactor->name . " (" . $model->strategicFactor->category . ")", "for"); ?>
                <?php echo CHtml::textField("targets[sf][$x][value]", $model->value, ['class' => 'span12']); ?>
                <?php echo CHtml::tag('span', [], '<b>Desc:</b> ' . $model->strategicFactor->description, ""); ?>
            </div>
        </div>
    <?php }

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
    var plant = $('#targets_plant_id')[0].value;
    // FIXME: we need to use relative URL here instead of absolute URL with localhost
    window.location.href = "<?php echo $url ?>&plant_id="+plant+"&year="+this.value;
  });
  $('#targets_plant_id').on('change', function() {
    var year = $('#targets_year')[0].value;
    // FIXME: we need to use relative URL here instead of absolute URL with localhost
    window.location.href = "<?php echo $url; ?>&plant_id="+this.value+"&year="+year;
  });
</script>
