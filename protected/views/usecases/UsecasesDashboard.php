<?php
/* @var $this UsecasesController */
/* @var $model Usecases */

    // compute the dashboard figures
    // compute progess to i4.0
    $finished_usecases = UsecasesImplementations::model()->count([
        'with' => 'implementations',
        'condition' => 'implementations.doi=5',
    ]);

    $plants_cnt = Plants::getLocationCount(); 
    $usecases_cnt = Usecases::model()->count();
    $i40progress = $finished_usecases / ($plants_cnt * $usecases_cnt) * 100;
    $maturity_cnt = []; $level_progress=[]; $level_savingPotential = [];
    foreach (range(1, 6) as $mlevel) {
        $maturity_cnt[$mlevel] = Usecases::model()->countByAttributes(['digi_stage' => $mlevel]);
        $finished_usecases_level = UsecasesImplementations::model()->count([
            'with' => ['implementations','usecases'],
            'condition' => "implementations.doi=5 AND usecases.digi_stage=$mlevel",
        ]);
        if ($maturity_cnt[$mlevel] > 0)
            $level_progress[$mlevel] = $finished_usecases_level / ($plants_cnt * $maturity_cnt[$mlevel]) * 100;
        else
            $level_progress[$mlevel] = 0;
        $level_savingPotential[$mlevel] = Usecases::getGlobalSavingPotential($mlevel);
    }
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Digitalization Dashboard</h1>


<div class="row-fluid">
    <div class="span4 chart site-charter-chart" style="position: static;">
        <h4>Overview</h4>
        <ul class="unstyled">
        <ul>
            <li><?php echo "Digital ".CHtml::link('Usecases', ['Usecases/index']); ?>: <b><?php echo $usecases_cnt;?></b></li>
            <li><?php echo "Digital ".CHtml::link('Enabler', ['Enablers/index']); ?>: <b><?php echo Enablers::model()->count();?></b></li>
            <li><?php echo "Digital ".CHtml::link('Technologies', ['DigiTechnologies/index']); ?>: <b><?php echo DigiTechnologies::model()->count();?></b></li>
            <li>Usecase Dependencies: <b><?php echo UsecasesUsecases::model()->count();?></b></li>
            <li><?php echo "Implementations in ".CHtml::link('Plants', ['implementations/byPlants', 'id' => 1]); ?>: <b><?php echo $plants_cnt;?></b></li>
            <li>Total Number of required implementations: <b><?php echo $plants_cnt * $usecases_cnt; ?></b></li>
            <li>Total Saving Potential from all usecases until 2026 [€/a]: <b><?php echo number_format(Usecases::getGlobalSavingPotential(),2);?></b></li>
            </ul>
        </ul>
    </div>
    <div class="span3 chart site-charter-chart" style="position: static;">
        <h4>Progress</h4>
        <h1 style="text-align:center;"><?php echo number_format($i40progress, 1)." %"; ?></h1>
        <p>towards Industriy 4.0</p>
    </div>
    <div class="span5 chart site-charter-chart" style="position: static;">
        <h4>Usecases</h4>
        <table class="table table-striped">
            <thead>
            <tr><td>Maturity Level</td><td># Usecases</td><td>Progress</td><td>Potential</td></tr>
            </thead>
            <tbody>
            <?php foreach (range(1,6) as $mlevel) {
                echo "<tr>".
                    CHtml::tag('td', [], "$mlevel: " . Usecases::getMaturityLevel()[$mlevel]).
                    CHtml::tag('td', [], $maturity_cnt[$mlevel]).
                    CHtml::tag('td', [], number_format($level_progress[$mlevel],1)." %").
                    CHtml::tag('td', [], number_format($level_savingPotential[$mlevel], 2)." €").
                    "</tr>";
            } ?>
            </tbody>
        </table>
    </div>
</div>

<h1>Usecase Statistics</h1>

<div class="row-fluid">
    <div class="span4 chart site-charter-chart"><h4>Order Types</h4>
        <canvas id="byApplication" width="300" height="200" ></canvas>
    </div>
    <div class="span4  chart site-charter-chart"><h4>Scopes</h4>
        <canvas id="byOrderType" width="300" height="200" ></canvas>
    </div>
    <div class="span4  chart site-charter-chart"><h4>Maturity Level</h4>
        <canvas id="byMaturityLevel" width="300" height="200" ></canvas>
    </div>
</div>

<h1>Use Case Ranking</h1>
<div class="row-fluid">
    <div class="span12 chart site-charter-chart"><h4>Top 20 Usecases</h4>
        <canvas id="ranking" width="300" height="200" ></canvas>
    </div>
</div>

<?php
    // load plugin required for this page
    Yii::app()->ytk->register('chartjs');
    // get data 
    $data = [];
    $data['CTO'] = Usecases::model()->count('scope LIKE "%CTO%"');
    $data['ETO'] = Usecases::model()->count('scope LIKE "%ETO%"');
    $data['Projects'] = Usecases::model()->count('scope LIKE "%Projects%"');
    $data2 = [];
    $data2['Digitalization'] = Usecases::model()->count('scope LIKE "%Digitalization%"');
    $data2['Collaboration'] = Usecases::model()->count('scope LIKE "%Collaboration%"');
    $data2['Automation'] = Usecases::model()->count('scope LIKE "%Automation%"');

    $usecases = CHtml::listData(Usecases::model()->findAll(['order' => 'total_potential DESC', 'limit' => 20]), 'name', 'total_potential');
?>

<script>
    new Chart(document.getElementById("byApplication"), {
		// The type of chart we want to create
		type: 'doughnut', 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($data)); ?>,
			// color: 'green',
			datasets: [{
                backgroundColor: function(context) {
                // context allows us to refer to data of the current chart such as the number of data items
                return ['rgb(158, 242, 84)','rgb(114, 194, 238)','rgb(31, 120, 180)'];
				},
				borderWidth: 0,
				data: <?php echo json_encode(array_values($data)); ?>
			}]
		},

		// Configuration options go here
		options: {
			plugins: {
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			}
		}
    });
    new Chart(document.getElementById("byOrderType"), {
		// The type of chart we want to create
		type: 'doughnut', 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($data2)); ?>,
			datasets: [{
                backgroundColor: function(context) {
                // context allows us to refer to data of the current chart such as the number of data items
                return ['rgb(158, 242, 84)','rgb(114, 194, 238)','rgb(31, 120, 180)'];
				},
				borderWidth: 0,
				data: <?php echo json_encode(array_values($data2)); ?>
			}]
		},

		// Configuration options go here
		options: {
			plugins: {
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			}
		}
    });
    new Chart(document.getElementById("byMaturityLevel"), {
		// The type of chart we want to create
		type: 'doughnut', 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(range(1,6)); ?>,
			datasets: [{
                backgroundColor: function(context) {
                // context allows us to refer to data of the current chart such as the number of data items
                return ['rgb(158, 242, 84)','rgb(114, 194, 238)','rgb(31, 120, 180)','rgb(23, 171, 13)','rgb(255, 110, 107)', 'rgb(227, 26, 28)'];
				},
				borderWidth: 0,
				data: <?php echo json_encode(array_values($maturity_cnt)); ?>
			}]
		},

		// Configuration options go here
		options: {
			plugins: {
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			}
		}
    });

    new Chart(document.getElementById("ranking"), {
		// The type of chart we want to create
		type: 'bar', 
		// The data for our dataset
		data: {
			labels: <?php echo json_encode(array_keys($usecases)); ?>,
			datasets: [{
                backgroundColor: function(context) {
                // context allows us to refer to data of the current chart such as the number of data items
                return ['rgb(158, 242, 84)','rgb(114, 194, 238)','rgb(31, 120, 180)'];
				},
				borderWidth: 0,
				data: <?php echo json_encode(array_values($usecases)); ?>
			}]
		},

		// Configuration options go here
		options: {
			plugins: {
				colorschemes: {
					scheme: 'brewer.Paired12'
				}
			}
		}
    });
</script>