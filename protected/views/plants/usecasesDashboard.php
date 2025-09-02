<?php
/* @var $this ProjectsController */
/* @var $model Plants */

$this->breadcrumbs = array(
    'Plants' => ['index'],
    $model->name => ['view', 'id' => $model->id],
    'Usecases',
);
?>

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
            ['label' => 'Usecases', 'url' => ['plants/usecasesDashboard', 'id' => $model->id], 'htmlOptions' => ['class' => 'disabled']],
            ['label' => 'Automation', 'url' => ['plants/automationDashboard', 'id' => $model->id], 'htmlOptions' => []],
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
$baseline_usecases = [1,2,3,5,7,8,10,11,14,18,27,28];
$infrastrucutre_focus_usecases = [108,109,110,111,112,113,114,115,116,131];
?>

<div class="row">
	<div class="span8">       
        <h1><?php echo Pmp::getPlantsIconImg($model->id); ?> <?php echo $model->name; ?> <small>Digitalization Dashboard</small></h1>
	</div>
	<div class="pull-right">
        <?php $this->widget('bootstrap.widgets.TbButtonGroup', array(
            'size' => 'small', // null, 'large', 'small' or 'mini'
            'type' => 'null', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => array(
                array('label' => 'Roadmap', 'url' => array('implementations/byPlants', 'id' => $model->id), 'visible' => UserIdentity::hasRole('preview')), 
            ),
        ));?>

		<?php $this->widget('ytk.ytkminipager', [
            'model' => 'Plants',
            'filter' => 'active=1 AND orga_level_id='.Plants::plant,
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttonSize' => 'small',
			'item' => $model,
            'url' => 'plants/usecasesDashboard',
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
            $rows = UsecasesService::countUsecases($model->id, [1,2,3,4,5]);
            $data = UsecasesService::rows2doi($rows);
            $totalUsecasesCnt = UsecasesService::countUsecasesInScope([1,2,3,4,5]);
            if ($totalUsecasesCnt > 0) {
                $maturity = ($data[5] + $data[4]) / $totalUsecasesCnt * 100;
                $maturity = number_format($maturity, 0)." % ";
            } else 
                $maturity = "N/A";
                UsecasesService::renderWidget("Total Digitalization Usecases", $maturity, $data, 'chart span12');
            echo '</div><br><div class="row-fluid">';
            // prepare the data
            $rows = UsecasesService::countUsecases($model->id, [1,2,3,4,5], null, null, "2023-01-01");
            $data = UsecasesService::rows2doi($rows);
            $totalUsecasesCnt = UsecasesService::countUsecasesInScope([1,2,3,4,5]);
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
        <h4>IIoT <small>connected machines</small></h4>
            <?php 
                // count the number of connected machines by counting the iiotDeviceId tag on all machines of this plant; 
                // this can also be done with a more elegant sql query but this code does the job by counting
                $cnt = 0;
                foreach ($model->machines as $machine) {
                    foreach ($machine->tags as $tag) {
                        if ($tag->key == "iiotDeviceId")
                            $cnt++;
                    }
                }
                if (count($model->machines) > 0)
                    echo CHtml::tag('p', ['style' => 'text-align:center;font-size:40px;'], number_format(100*$cnt/count($model->machines),0)." %");
                else
                    echo CHtml::tag('p', ['style' => 'text-align:center;font-size:40px;', 'class' => 'muted'], " N/A");
                echo "Machines: $cnt | ".count($model->machines)." <br>\n";
            ?>
        </div>
    </div>
	<div class="span8 chart">
        <div class="span6">
            <?php
                $rows = UsecasesService::countUsecases($model->id, range(0,5), array_merge($baseline_usecases, $infrastrucutre_focus_usecases), null);
                $data = UsecasesService::rows2doi($rows);
                $totalUsecasesCnt = count(array_merge($baseline_usecases, $infrastrucutre_focus_usecases));
                if ($totalUsecasesCnt > 0) {
                    $maturity = ($data[5]+$data[4]) / $totalUsecasesCnt * 100;
                    $maturity = number_format($maturity, 0)." % ";
                } else 
                    $maturity = "N/A";
                UsecasesService::renderWidget("Infrastructure Usecases", $maturity, $data, 'span12');
            ?>

            <table class="table">
                <thead>
                    <tr><th>Use case Infrastructure</th><th width="75px">Status</th></tr>
                </thead>
                <tbody>
                    <?php
                        $usecases = Usecases::model()->findAllByAttributes(['usecases_id' => $infrastrucutre_focus_usecases]);
                        foreach ($usecases as $uc): ?>
                        <tr>
                            <td><?php echo CHtml::link("$uc->name", ['usecases/view', 'id' => $uc->usecases_id]); ?></td>
                            <?php echo UsecasesService::getUcStatusMarkup($model, $uc->usecases_id); ?>
                        </tr>
                    <?php endforeach;?>
                </tbody>
            </table>

        </div>
        <div class="span6">
            <table class="table">
                <thead>
                    <tr><th>Use case Lead Applications</th><th width="75px">Status</th></tr>
                </thead>
                <tbody>
                    <?php
                        $usecases = Usecases::model()->findAllByAttributes(['usecases_id' => $baseline_usecases]);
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

<div class="row-fluid">
</div>

<h3>Progress in Departments</h3>
<div class="row-fluid">
    <?php foreach (['Assembly', 'Machining', 'Planning', 'Maintenance', 'Warehouse', 'Testing', 'Other', 'Plant'] as $idx => $department) {
        UsecasesService::computeRenderWidget($department, $model, [1,2,3,4,5]);
        if (($idx+1) % 3 == 0) {
            echo '</div><br><div class="row-fluid">';
        }
    } ?>
</div>
