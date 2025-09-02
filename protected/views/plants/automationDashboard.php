<?php
/* @var $this ProjectsController */
/* @var $model Plants */

$this->breadcrumbs = array(
    'Plants' => ['index'],
    $model->name => ['view', 'id' => $model->id],
    'Automation',
);?>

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
            ['label' => 'Automation', 'url' => ['plants/automationDashboard', 'id' => $model->id], 'htmlOptions' => ['class' => 'disabled']],
            ['label' => 'Charter', 'url' => ['plants/sitecharter', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Advanced', 'url' => ['plants/sitecharter2', 'id' => $model->id], 'htmlOptions' => [], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])], 
            ['label' => 'Assessment', 'url' => ['plants/siteAssessment', 'id' => $model->id], 'htmlOptions' => [], 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])],
            ['label' => 'Machine', 'url' => ['plants/machineParkOverview', 'id' => $model->id], 'htmlOptions' => []],
            ['label' => 'Product', 'url' => ['plants/productsOverview', 'id' => $model->id], 'htmlOptions' => []] ,
        ],
    ]);?>
    </div>
</div>

<?php
// preselection of usecases in groups
$automation_usecases = range(30,48);
?>

<?php //** Do not change the code above as it shall be refactored into a common class wiht the digi usecasesDashboard and potentially also with the usecase matrix **// ?>

<div class="row">
	<div class="span8">       
        <h1><?php echo Pmp::getPlantsIconImg($model->id); ?> <?php echo $model->name; ?> <small>Automation Dashboard</small></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', [
            'model' => 'Plants',
            'filter' => 'active=1 AND orga_level_id='.Plants::plant,
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttonSize' => 'small',
			'item' => $model,
            'url' => 'plants/automationDashboard',
            'links' => true,
		]); ?>
	</div>
</div><br/>

<div class="row-fluid">
	<div class="span4">
        <div class="chart">
        <h4>Overview</h4>
            <ul class="unstyled">
                <li>Legal entity: <b><?php echo $model->longname; ?></b></li>
                <li>Division: <b><?php echo $model->divisionname; ?></b> </li>
                <li>Business unit: <b><?php echo $model->buname;?></b></li>
                <li>Location: <b><?php echo $model->city; ?></b></li>
                <li>Region: <b><?php echo $model->region; ?></b></li>
                <li>Cost Level: <b><?php echo $model->cost_level; ?></b></li>
                <li>Order type: <b><?php echo $model->order_type; ?></b></li>
            </ul>
        </div>
        <br>
        <div class="row-fluid">
        <?php
            // prepare the data
            $rows = UsecasesService::countUsecases($model->id, ['A']);
            $data = UsecasesService::rows2doi($rows);
            $totalUsecasesCnt = UsecasesService::countUsecasesInScope(['A']);
            if ($totalUsecasesCnt > 0) {
                $maturity = ($data[5] + $data[4]) / $totalUsecasesCnt * 100;
                $maturity = number_format($maturity, 0)." % ";
            } else 
                $maturity = "N/A";
                UsecasesService::renderWidget("Total Automation Usecases", $maturity, $data, 'chart span12');
            echo '</div><br><div class="row-fluid">';
            // prepare the data
            $rows = UsecasesService::countUsecases($model->id, ['A'], null, null, "2023-01-01");
            $data = UsecasesService::rows2doi($rows);
            $totalUsecasesCnt = UsecasesService::countUsecasesInScope(['A']);
            if ($totalUsecasesCnt > 0) {
                $maturity = ($data[5] + $data[4]) / $totalUsecasesCnt * 100;
                $maturity = number_format($maturity, 0)." % ";
            } else 
                $maturity = "N/A";
            UsecasesService::renderWidget("Previous Year", $maturity, $data, 'chart span12');
        ?>
        </div>
        <br>
        <div class="chart">
        <h4>Machines <small>inventory</small></h4>
            <?php 
                // count the number of connected machines by counting the iiotDeviceId tag on all machines of this plant; 
                // this can also be done with a more elegant sql query but this code does the job by counting
                
                // compute the KPIs to be shown here
                $machine_cnt = count($model->machines);
                if ($machine_cnt == 0) {
                    echo "no machines to anaylze";
                } else {
                    $original_value = array_sum(array_column($model->machines, 'original_capex'));
                    $average_age = array_sum(array_column($model->machines, 'fabrication_year')) / $machine_cnt;
                    $deprication_time = 10; // we assume 10 years of deprecation
                    $remaining_value = 0;
                    foreach ($model->machines as $machine) {
                        $age = 2023 - $machine->fabrication_year;
                        $remaining_value += ($deprication_time - min($deprication_time, $age)) * $machine->original_capex / $deprication_time;
                    }
                    if ($original_value > 0)
                        $relative_value = $remaining_value/$original_value*100;
                    else
                        $relative_value = 0;

                    echo "Machines: <b> ".$machine_cnt."</b> <br>\n";
                    echo "Fabrication years average: <b>".number_format($average_age, 0)."</b><br>";
                    echo "Total Original capex value: <b>€ ".number_format($original_value, 2)."</b><br>";
                    echo "Remaining value: <b>€ ".number_format($remaining_value)."</b><br>";
                    echo "Original to current value ratio: <b> ".number_format($relative_value, 1)." %</b><br>";
                }
            ?>
        </div>
    </div>
	<div class="span8 chart">
        <div class="span12">
            <?php
                $rows = UsecasesService::countUsecases($model->id, ['A']);//, array_merge($automation_usecases));
                $data = UsecasesService::rows2doi($rows);
                $totalUsecasesCnt = UsecasesService::countUsecasesInScope(['A']);
                if ($totalUsecasesCnt > 0) {
                    $maturity = ($data[5] + $data[4]) / $totalUsecasesCnt * 100;
                    $maturity = number_format($maturity, 0)." % ";
                } else 
                    $maturity = "N/A";
                UsecasesService::renderWidget("Automation Usecases", $maturity, $data, 'span12');
            ?>
            <table class="table">
                <thead>
                    <tr><th>Use case Automation</th><th width="75px">Status</th></tr>
                </thead>
                <tbody>
                    <?php
                        $usecases = Usecases::model()->findAllByAttributes(['usecases_id' => $automation_usecases]);
                        foreach ($usecases as $uc): ?>
                        <tr>
                        <td><?php echo CHtml::link("$uc->name", ['usecases/view', 'id' => $uc->usecases_id]); ?></td>
                            <?php echo UsecasesService::getUcStatusMarkup($model, $uc->usecases_id); ?>
                        </tr>
                    <?php endforeach;?>
                </tbody>
            </table>

        </div>
    </div>
</div>
<br>
