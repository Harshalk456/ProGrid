<?php
/* @var $this ProjectsController */
/* @var $model Plants */

// load plugin required for this page
Yii::app()->ytk->register('chartjs');

$this->breadcrumbs = [
    'Plants' => ['index'],
    $model->name => ['view', 'id' => $model->id],
    'Advanced',
]; ?>

<div class="row-fluid">
    <div class="span4">
        <?php $this->widget('bootstrap.widgets.TbBreadcrumbs', ['links' => $this->breadcrumbs]); 
           $this->breadcrumbs = null;
        ?>
    </div>
    <div class="pull-right">
    <?php $this->widget('bootstrap.widgets.TbButtonGroup', [
        'size' => 'small', // null, 'large', 'small' or 'mini'
        'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'htmlOptions' => ['class' => 'filter-btn'],
        'buttons' => [
            ['label' => 'Lean', 'url' => ['plants/lean', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Digi', 'url' => ['plants/digi', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Usecases', 'url' => ['plants/usecasesDashboard', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Automation', 'url' => ['plants/automationDashboard', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Charter', 'url' => ['plants/sitecharter', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Advanced', 'url' => ['plants/sitecharter2', 'id' => $model->id], 'htmlOptions' => ['class' => 'disabled'], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])], 
            ['label' => 'Assessment', 'url' => ['plants/siteAssessment', 'id' => $model->id], 'htmlOptions' => [], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])],
            ['label' => 'Machine', 'url' => ['plants/machineParkOverview', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Product', 'url' => ['plants/productsOverview', 'id' => $model->id], 'htmlOptions' => []] ,
        ],
    ]);?>
    </div>
</div>

<?php
// we want to have such functions in a different file, e.g. the model or a markup layer but not here
 ?>

<div class="row-fluid">
	<div class="span6">
        <h1><?php echo Pmp::getPlantsIconImg($model->id)." $model->name "; ?><small> Site Charter Advanced</small></h1>
	</div>
	<div class="pull-right">
        <?php $this->widget('bootstrap.widgets.TbButtonGroup', array(
            'size' => 'small', // null, 'large', 'small' or 'mini'
            'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => array(
                array('label' => 'Editor', 'url' => array('plantKpi/siteEdit2', 'plants_id' => $model->id), 'visible' => UserIdentity::hasRole('preview')),
            ),
        ));?>
		<?php $this->widget('ytk.ytkminipager', array(
            'model' => 'Plants',
            'filter' => 'active=1 AND orga_level_id='.Plants::plant,
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttonSize' => 'small',
            'item' => $model,
            'url' => 'plants/sitecharter2',
            'links' => true,
        ));?>
	</div>
</div><br/>

<div class="row-fluid">
    <div class="span6 chart site-charter-chart">
        <h4>Overview</h4>
        <ul class="unstyled">
            <li>Legal entity: <b><?php echo $model->longname; ?></b></li>
            <li>Division: <b><?php echo $model->divisionname; ?></b> </li>
            <li>Business unit: <b><?php echo $model->buname; ?></b></li>
            <li>Location: <b><?php echo $model->city; ?></b></li>
            <li>Region:  <b><?php echo $model->region; ?></b></li>
            <li>Cost Level: <b><?php echo $model->cost_level; ?></b></li>
            <li>Order type: <b><?php echo $model->order_type; ?></b></li>
            <li>Shift model: <?php echo PlantStrategicFactors::namedSfValue(1, $model->id); // Shift model ?></li>
        </ul>
    </div>
   </div>
</div>
<br/>

<div class="row-fluid">
    <div class="span6 chart site-charter-chart"><h4>Workshop Utilization</h4>
        <canvas id="utilization" width="300" height="200" ></canvas>
    </div>
    <div class="span6 chart site-charter-chart"><h4>Employees on site</h4>
        <canvas id="employees" width="300" height="200" ></canvas>
    </div>
</div>

<div class="row-fluid">
    <div class="span6 chart site-charter-chart"><h4>Quality</h4>
        <canvas id="quality2" width="300" height="200" ></canvas>
    </div>
    <div class="span6 chart site-charter-chart"><h4>Cost indicator</h4>
        <canvas id="costindicator" width="300" height="200" ></canvas>
    </div>
</div>

<div class="row-fluid">
    <div class="span6 chart site-charter-chart"><h4>Customer</h4>
        <canvas id="customer" width="300" height="200" ></canvas>
    </div>
    <div class="span6 chart site-charter-chart"><h4>OpEx Saving initiative</h4>
    <?php
        // load the saving table from LxSavingReporting into this chart
        $dataProvider = new CActiveDataProvider('Plants', array(
            'criteria' => array(
                'condition' => "id='" . $model->id . "'",
            ),
        ));
        extract(Projects::computeSavings($dataProvider));
        $this->renderPartial('_savingsLwaterfall', array(
            'doi' => $doi,
            'offset' => $offset,
            'saving_target' => $saving_target,
        ));?>
    </div>
</div>

<?php
    // get data for the utilization chart from the database
    $timespan = range(2017, Pmp::currentYear);
    $booked_hours = PlantKpi::getKpiAggregationGroup('sum', 139, $model->id, $timespan, 0, 'year');
    $budgeted_hours = PlantKpi::getKpiAggregationGroup('sum', 138, $model->id, $timespan, 0, 'year');
    $difte = PlantKpi::getKpiAggregationGroup('sum', 17, $model->id, $timespan, 0, 'year');
    $indifte = PlantKpi::getKpiAggregationGroup('sum', 18, $model->id, $timespan, 0, 'year');
    $diftetemp = PlantKpi::getKpiAggregationGroup('sum', 99, $model->id, $timespan, 0, 'year');
    $costCenterCost = PlantKpi::getKpiAggregationGroup('sum', 134, $model->id, $timespan, 0, 'year');
    $inventory = PlantKpi::getKpiAggregationGroup('sum', 154, $model->id, $timespan, 0, 'year');
    $wip = PlantKpi::getKpiAggregationGroup('sum', 155, $model->id, $timespan, 0, 'year');
    $warrentyCost = PlantKpi::getKpiAggregationGroup('sum', 152, $model->id, $timespan, 0, 'year');
    $qualityCost = PlantKpi::getKpiAggregationGroup('sum', 153, $model->id, $timespan, 0, 'year');
    $utilization = PlantKpi::getKpiAggregationGroup('sum', 140, $model->id, $timespan, 0, 'year', null);
    $hourlyRate = PlantKpi::getKpiAggregationGroup('sum', 137, $model->id, $timespan, 0, 'year', null);
    $deliveryPerf = PlantKpi::getKpiAggregationGroup('sum', 158, $model->id, $timespan, 0, 'year', null);
    $orderIntake = PlantKpi::getKpiAggregationGroup('sum', 185, $model->id, $timespan, 0, 'year', null);
    $orderBacklog = PlantKpi::getKpiAggregationGroup('sum', 186, $model->id, $timespan, 0, 'year', null);

    // compute ratio dir to indir
    $dirindirFteRatio = $difte;
    foreach ($dirindirFteRatio as $i => $v) {
        if (($difte[$i] + $indifte[$i])>0)
            $dirindirFteRatio[$i] = round(100*$indifte[$i] / ($difte[$i] + $indifte[$i]),1);
        else
            $dirindirFteRatio[$i] = null;
    }
?>

<script>
    var customTooltip = { callbacks: { label: function(tooltipItem, data) {
        return data.datasets[tooltipItem.datasetIndex].label + ": " + Math.round(tooltipItem.yLabel).toLocaleString();
    }}};   

    // Workshop Utilization chart 
    new Chart(document.getElementById("utilization"), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($timespan); ?>,
            datasets: [{
                label: "Utilization",
                type: "line",
                backgroundColor: "rgb(230,0,50)",
                borderColor: 'rgb(230,0,50)',
                fill: false,
                data: <?php echo json_encode(array_values($utilization)); ?>,
                yAxisID: 'rightAxis',
                lineTension: 0  // this switches of cubic interpolation
                }, {
                label: "Booked Hours",
                type: "bar",
                backgroundColor: "rgba(0,150,220,1.0)",
                data: <?php echo json_encode(array_values($booked_hours)); ?>,
                yAxisID: 'leftAxis'
                }, {
                label: "Budgeted Hours",
                type: "bar",
                backgroundColor: "rgba(0,0,0,0.2)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($budgeted_hours)); ?>,
                yAxisID: 'leftAxis'
            }]
        },
        options: {
            plugins: {
                title: {
                        display: false,
                        text: 'Plant Utilization'
                    },
                legend: {
                        display: true,
                        position: 'bottom'
                    }
                },
            scales: {
                leftAxis: {
                        type: 'linear',
                        min:0,
                        position: 'left',
                title: {
                    display: true,
                    text: 'hours / h'
                    }
                },
                rightAxis: {
                        type: 'linear',
                        min:0,
                        position: 'right',
                title: {
                    display: true,
                    text: 'utilization / %'
                    }
                }
            }
        }
    });
    // Employees on site chart
    new Chart(document.getElementById("employees"), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($timespan);?>,
            datasets: [{
                label: "Share of GEA Indirect",
                type: "line",
                backgroundColor: "rgb(230,0,50)",
                borderColor: 'rgb(230,0,50)',
                data: <?php echo json_encode(array_values($dirindirFteRatio));?>,
                fill: false,
                yAxisID: 'rightAxis',
                lineTension: 0  // this switches of cubic interpolation
            },{
                label: "GEA FTE Production",
                type: "bar",
                backgroundColor: "rgba(0,150,220,1.0)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($difte));?>,
                yAxisID: 'leftAxis'
            },{
                label: "Indirect FTE Production ",
                type: "bar",
                backgroundColor: "rgba(0,0,0,0.2)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($indifte));?>,
                yAxisID: 'leftAxis'
            },{
                label: "Temps FTE Production ",
                type: "bar",
                backgroundColor: "rgba(0,0,0,0.4)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($diftetemp));?>,
                yAxisID: 'leftAxis'
            }]
        },
        options: {
            plugins: {
                title: {
                        display: false,
                        text: 'FTE'
                    },
                legend: {
                        display: true,
                        position: 'bottom'
                    },
                },
            scales: {
                leftAxis: {
                        type: 'linear',
                        min:0,
                        position: 'left',
                title: {
                    display: true,
                    text: 'FTE'
                    },
                },
                rightAxis: {
                        type: 'linear',
                        position: 'right',
                        max:100,
                title: {
                    display: true,
                    text: 'share / %'
                    },
                }
            }
        }
    });

    // Quality chart
    new Chart(document.getElementById("quality2"), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($timespan); ?>,
            datasets: [{
                label: "Warrenty Cost",
                type: "bar",
                backgroundColor: "rgba(0,150,220,1.0)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($warrentyCost)); ?>,
                yAxisID: 'leftAxis'
            },{
                label: "Quality Cost",
                type: "bar",
                backgroundColor: "rgba(0,0,0,0.2)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($qualityCost)); ?>,
                yAxisID: 'leftAxis'
            },{
                label: "Customer Delivery Performance",
                type: "line",
                backgroundColor: "rgb(230,0,50)",
                borderColor: 'rgb(230,0,50)',
                fill: false,
                data: <?php echo json_encode(array_values($deliveryPerf)); ?>,
                yAxisID: 'rightAxis',
                lineTension: 0  // this switches of cubic interpolation
            }]
        },
        options: {
            plugins: {
                title: {
                    display: false,
                    text: 'Cost Indicator'
                },
                legend: {
                    display: true,
                    position: 'bottom'
                    }
                },
            scales: {
                leftAxis: {
                        type: 'linear',
                        min:0,
                        position: 'left',
                title: {
                    display: true,
                    text: 'cost / €'
                    },
                    ticks: {
                        display:true,
                        callback: function(tick) {
                            return '€' + tick.toLocaleString();
                        }
                    }, 
                },
                rightAxis: {
                        type: 'linear',
                        position: 'right',
                        max:110,
                title: {
                    display: true,
                    text: 'delivery / %'
                    },
                }
            }
        }
    });

    // Cost indicator chart
    new Chart(document.getElementById("costindicator"), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($timespan); ?>,
            datasets: [{
                label: "Cost Center Cost",
                type: "bar",
                backgroundColor: "rgba(0,0,0,0.2)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($costCenterCost)); ?>,
                yAxisID: 'leftAxis'
            },{
                label: "Inventory",
                type: "bar",
                backgroundColor: "rgba(0,0,0,0.4)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($inventory)); ?>,
                yAxisID: 'leftAxis'
            },{
                label: "WIP",
                type: "bar",
                backgroundColor: "rgba(0,0,0,0.6)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($wip)); ?>,
                yAxisID: 'leftAxis'
            },{
                label: "hourly rate",
                type: "line",
                backgroundColor: "rgb(230,0,50)",
                borderColor: 'rgb(230,0,50)',
                data: <?php echo json_encode(array_values($hourlyRate)); ?>,
                yAxisID: 'rightAxis',
                lineTension: 0
            }]
        },
        options: {
            plugins: {
                title: {
                    display: false,
                    text: 'Cost Indicator'
                },
                legend: {
                    display: true,
                    position: 'bottom'
                    }
                },
            scales: {
                leftAxis: {
                        type: 'linear',
                        min:0,
                        position: 'left',
                title: {
                    display: true,
                    text: 'cost / €'
                    },
                    ticks: {
                        display:true,
                        callback: function(tick) {
                            return '€' + tick.toLocaleString();
                        }
                    }, 
                },
                rightAxis: {
                        type: 'linear',
                        position: 'right',
                        max:250,
                title: {
                    display: true,
                    text: 'rate / €/h'
                    },
                }
            }
        }
    });

    // Customer Chart
    new Chart(document.getElementById("customer"), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($timespan); ?>,
            datasets: [{
                label: "Order Intake",
                type: "bar",
                backgroundColor: "rgba(0,150,220,1.0)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($orderIntake)); ?>,
                yAxisID: 'leftAxis'
            },{
                label: "Order Backlog",
                type: "bar",
                backgroundColor: "rgba(0,0,0,0.2)",
                backgroundColorHover: "#3e95cd",
                data: <?php echo json_encode(array_values($orderBacklog)); ?>,
                yAxisID: 'leftAxis'
            }]
        },
        options: {
            plugins: {
                title: {
                    display: false,
                    text: 'Customer'
                },
                legend: {
                    display: true,
                    position: 'bottom'
                    }
                },
            scales: {
                leftAxis: {
                        type: 'linear',
                        min:0,
                        position: 'left',
                title: {
                    display: true,
                    text: 'cost / €'
                    },
                    ticks: {
                        display:true,
                        callback: function(tick) {
                            return '€' + tick.toLocaleString();
                        }
                    }, 
                },
            }
        }
    });
</script>