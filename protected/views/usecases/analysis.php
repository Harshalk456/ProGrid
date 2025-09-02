<?php
/* @var $this UsecasesController */
/* @var $dataProvider Usecases */

$this->breadcrumbs = [
	'Usecases' => ['index'],
	'Analysis',
];
?>

<div class="row">
	<div class="span5">
        <h1>Use-cases Inspector</h1>
	</div>
    <div class="pull-right">
        <?php 
            $this->widget('bootstrap.widgets.TbButtonGroup', [
                'size' => 'small', 
                'type' => 'null',
                'htmlOptions' => ['class' => 'filter-btn'],
                'buttons' => [
                    ['label' => 'CTO', 'url' => ['usecases/analysis', 'filter' => 'CTO'], 'htmlOptions' => $filter === 'CTO' ? ['class' => 'disabled'] : []],
                    ['label' => 'ETO', 'url' => ['usecases/analysis', 'filter' => 'ETO'], 'htmlOptions' => $filter === 'ETO' ? ['class' => 'disabled'] : []],
                    ['label' => 'Proj', 'url' => ['usecases/analysis', 'filter' => 'Projects'], 'htmlOptions' => $filter === 'Projects'? ['class' => 'disabled'] : []],
                    ['label' => 'LC', 'url' => ['usecases/analysis', 'filter' => 'LC'], 'htmlOptions' => $filter === 'LC' ? ['class' => 'disabled'] : []],
                    ['label' => 'HC', 'url' => ['usecases/analysis', 'filter' => 'HC'], 'htmlOptions' => $filter === 'HC' ? ['class' => 'disabled'] : []],
                    ['label' => '', 'htmlOptions' => ['class' => 'invisible']],
                    ['label' => 'root', 'url' => ['usecases/analysis', 'filter' => 'root'], 'htmlOptions' => $filter === 'root' ? ['class' => 'disabled'] : []],
                    ['label' => 'Stand Alone', 'url' => ['usecases/analysis', 'filter' => 'standalone'], 'htmlOptions' => $filter === 'standalone' ? ['class' => 'disabled'] : []],
                    ['label' => '', 'htmlOptions' => ['class' => 'invisible']],
                    ['label' => 'Digi', 'url' => ['usecases/analysis', 'filter' => 'Digitalization'], 'htmlOptions' => $filter === 'Digitalization' ? ['class' => 'disabled'] : []],
                    ['label' => 'Collaboration', 'url' => ['usecases/analysis', 'filter' => 'Collaboration'], 'htmlOptions' => $filter === 'Collaboration' ? ['class' => 'disabled'] : []],
                    ['label' => 'Automation', 'url' => ['usecases/analysis', 'filter' => 'Automation'], 'htmlOptions' => $filter === 'Automation' ? ['class' => 'disabled'] : []],
                    ['label' => 'Security', 'url' => ['usecases/analysis', 'filter' => 'Security'], 'htmlOptions' => $filter === 'Security' ? ['class' => 'disabled'] : []],
                ],
            ]);	
        ?>
    </div>
</div>

<?php
    if (isset($dataProvider))
        $this->widget('bootstrap.widgets.TbGridView', [
            'id' => 'usecases-grid',
            'type' => 'striped',
            'dataProvider' => $dataProvider,
            'columns' => [
                'usecases_id',
                [   
                    'name' => 'Name',
                    'type' => 'raw',
                    'value' => function($data) { echo CHtml::link($data->name, ['Usecases/view', 'id' => $data->usecases_id]); }
                ],
                'total_potential:Eur',
            ],
            'pager' => [
                'class' => 'bootstrap.widgets.TbPager',
                'htmlOptions' => ['class' => 'pagination-progrid'],
                'displayFirstAndLast' => true,
            ],
        ]);
    else   
        echo "No Data Received";
?>