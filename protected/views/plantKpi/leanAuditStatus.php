<?php
/* @var $this PlantKpiController */

$this->breadcrumbs = [
	'Plants' => ['plants'],
	'Lean Dashboard' => ['plants/lean'],
	'Lean Audit Status',
];
?>


<div class="pull-right">
<?php
$btns = [];
foreach (range(2020, Pmp::currentYear) as $y) {
	$btns[] = array('label' => $y, 'url' => array('plantKpi/leanAuditStatus', 'year' => $y));
}
$this->widget('bootstrap.widgets.TbButtonGroup', array(
    'size' => 'small', 
    'type' => 'null',
    'htmlOptions' => ['class' => 'filter-btn'],
    'buttons' => array(
        array('label' => 'Year', 'items' => $btns),            
    ),
));
echo " ";
$this->widget('bootstrap.widgets.TbButton', [
    'size' => 'small', 
    'type' => 'primary',
    'htmlOptions' => ['class' => 'filter-btn'],
    'label' => 'Compile Summary',
    'url' => ['plantkpi/leanauditstatus', 'compile' => '1', 'year' => $year],
]);
echo "</div>";
?>
<h1><?php echo Pmp::getModelIconImg($this); ?> Status of Stored Lean Audit Files <small><?php echo $year; ?></small></h1>
<p>This page shows the status of the file-based micro repository for uploading and processing of lean audit files on server side.</p>

<?php
echo $protocol;

$this->widget('bootstrap.widgets.TbGridView', [
    'dataProvider' => $dataProvider,
    'columns' => [
        'id',
        [
            'name' => 'plant',
            'type' => 'raw',
            'value' => function($data) use($year) {
                return CHtml::link($data->name, ['plants/lean', 'plant' => $data->id, 'year' => $year]);
            }
        ],
        [
            'name' => 'file name',
            'type' => 'raw',
            'value' => function($data) use($fileinfo) { return basename($fileinfo[$data->id] ?? "N-A"); },
        ],
        [
            'name' => 'audit available',
            'type' => 'raw',
            'value' => function($data) use($year) {
                $results = PlantKpi::getKpiAggregationGroup('count', [Kpi::lean_score], $data->id, range($year, $year), 0, 'year', 0);
                $result = PlantKpi::getKpiAggregation('count', Kpi::lean_score, $data->id, $year);
                if ($result > 0)
                    return Ytk::EncodeSuccess("Available");
                else 
                    return Ytk::EncodeWarning("Missing");
            }
        ],
        [
            'name' => 'Options',
            'type' => 'raw',
            'value' => function($data) use($fileinfo, $year) {
                return
                    CHtml::link('Parse', array(
                        '/plantkpi/ReadLeanAudit', 
                        'filename' => basename($fileinfo[$data->id] ?? ""), 
                        'year' => $year), 
                        ['class' => 'btn-sm btn-progrid-secondary']).
                    " ".
                    CHtml::link('Upload', array(
                        '/plantKpi/uploadLean', 
                        'plants_id' => $data->id ?? "",
                        'year' => $year), 
                        ['class' => 'btn-sm btn-progrid-secondary']);
            }
        ]

    ],
]);
?>
