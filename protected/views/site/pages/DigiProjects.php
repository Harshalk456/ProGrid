<?php
// load plugin required for this page
Yii::app()->ytk->register('chartjs');

?>
<h1>Digi Projects <small>by DoI</small></h1>

<div width="40%">
  <canvas id="myChart" width="200" height="50" ></canvas>
</div>

<h2>Digi Projects at Pilot Sites</h2>
<?php
   // no file uploaded; show the existing data table
    $dataProvider = new CActiveDataProvider('Digiprojects', array('sort' => array(
            'defaultOrder' => 'start_date DESC')));
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'some-id',
        'dataProvider' => $dataProvider,
        'type' => 'striped',
        'columns' => array(
            'name',
            'desc',
            'doi',
            'start_date',
            'end_date',
            'updated_at',
        ),
        'pager' => [
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
        ],
    ));

    // moreover, we let the database count projects grouped by DOI and/or plant
    $criteria = new CDbCriteria(array(
        'select' => 'doi, COUNT(digiprojects_id) as prj_cnt',		// put the aggregation function and mapped variable names here
        'group' => 'doi',											// for this query, we can even let the database group the search results by DoI
    ));
    // we can create a query without an instance of the model class as follows   
    $rows = Yii::app()->db->commandBuilder->createFindCommand(DigiProjects::model()->tableSchema, $criteria)->queryAll();
    // reformat the output as basis of a visualization
    $data = array_fill(1,5,0);
    foreach ($rows as $r) {
        $data[$r['doi']] = $r['prj_cnt'];
    }

?>

<script>
	var ctx = $('#myChart');
	var chart = new Chart(ctx, {
		// The type of chart we want to create
		type: 'bar', //'doughnut', 'polarArea', 'pie', 'bar', 'line', 'radar (spiderweb), 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($data)); ?>,
			color: 'green',
			datasets: [{
				label: 'Digi Projects at Pilot Sites',
				borderColor: 'black',
				backgroundColor: ['#c7e9c0', '#a1d99b', '#74c476', '#31a354', '#006d2c'],
				borderWidth: 1,
				data: <?php echo json_encode(array_values($data)); ?>
			}]
		},

		// Configuration options go here
		options: {
			plugins: {
                legend: { display: false },
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			}
		}
	});
</script>
