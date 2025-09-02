<?php
/* @var $this ProductsController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
	'Technology Matrix',
];

$this->menu = [
	['label' => 'Add New Technology Matrix', 'url' => ['create']],
	['label' => 'Manage Technology Matrixes', 'url' => ['admin']],
	['label' => 'Technology Matrixes Report', 'url' => ['report'], 'visible' => UserIdentity::canSeeTechMatrixReport()],
    ['label' => 'Technology Matrixes Charts', 'url' => ['charts']],
];
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Technology Matrix Report</h1>

<!-- Filtering data according to division -->
<div class="pull-right">
    <span><b>Filter by Divison </b></span>
    <?php
        Pmp::createFilterButtons([
			'filter' => Plants::getDivisionsFilter(),
		], ['filter' => $filter]); 
    ?>
</div><br/>
<div class="clearfix"></div>

<?php $this->widget('bootstrap.widgets.TbGridView', [
	'dataProvider' => $dataProvider,
	'type' => 'striped',
    'htmlOptions' =>  ['class' => 'table-condensed'],
	'columns' => [
		[
			'name' => 'Plant Name',
			'type' => 'raw',
			'value' => function($data) {
				echo CHtml::link($data->name, ['/plants/view', 'id' => $data->id]);
			},
		], [
			'name' => 'Total Reported Hours in ProGrid',
			'value' => function($data) {
				$productsService = new ProductsService;
				echo $productsService->getSumOfYearlyBookedHoursForPlant($data->id);
			}
		], [
            'name' => 'Booked/Budgeted Hours (KPI)',
			'value' => function($data) {
                echo PlantKpi::getKpiNewest(139, $data->id) ? PlantKpi::getKpiNewest(139, $data->id)[0]->value : 'N/A';
			}
        ], [
            'name' => 'Progress',
            'value' => function($data) {               
                if (PlantKpi::getKpiNewest(139, $data->id)) {
                    $productsService = new ProductsService;

                    // Kpi=139 -> Booked internal hours for plant
                    $items = PlantKpi::getKpiNewest(139, $data->id);
                    $totalHours = $productsService->getSumOfYearlyBookedHoursForPlant($data->id);
                    $kpiAsNumber = (float)$items[0]->value;

                    if ($totalHours > 0 || $items[0]->value > 0) {
                        $percentage = ($totalHours / $kpiAsNumber) * 100;

                        echo '<div class="progress progress-success">';
                        echo '<div class="bar" style="color: black; width:' . ceil($percentage) .'%">' . ceil($percentage) .'%</div>';
                        echo '</div>';
                    } else {
                        echo '<div class="progress progress-success">';
                        echo '<div class="bar" style="color: black; width:0%">N/A</div>';
                        echo '</div>';
                    }
                } else {
                    echo 'N/A';
                }
            }
        ]		
	],
	'pager' => [
        'class' => 'bootstrap.widgets.TbPager',
        'htmlOptions' => ['class' => 'pagination-progrid'],
        'displayFirstAndLast' => true,
    ], 
]); ?>
