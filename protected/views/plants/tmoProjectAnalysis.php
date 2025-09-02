<?php
/* @var $this PlantsController */
/* @var $dataProvider Plants */
/* @var $year  */

$this->breadcrumbs = array(
	'Plants' => ['index'],
	'TMO Project Analysis Tool',
);
?>   

<div class="pull-right">
<?php 
    $month = $_GET['month'] ?? date('m');
    // count number of existing items
    $this->widget('bootstrap.widgets.TbButtonGroup', [
        'size' => 'small', 
        'type' => 'null', 
        'htmlOptions' => ['class' => 'filter-btn'],
        'buttons' => [
            ['label' => 'Monthly', 'url' => ['plants/tmoPrep', 'cmd' => 'monthly']],
            ['label' => 'Analysis', 'url' => ['plants/tmoPrepAnalysis']],
            ['label' => 'View Table', 'url' => ['plants/kpiTmotable']],
			['label' => '', 'htmlOptions' => ['class' => 'invisible']],
            ['label' => 'Edit FY'.Pmp::lastYear, 'url' => ['plants/updateTmoSavingActual']],
			['label' => '', 'htmlOptions' => ['class' => 'invisible']],
            ['label' => 'Project Download', 'url' => ['projects/download']],
		],
	]);

?>
</div>

<h1>TMO Project Analysis Tool</h1>
<div class="pull-right">
<?php echo "DoI: "; Pmp::createFilterButtons([
        'doi' => [
            'all doi' => 'all',
            'doi1' => 1,
            'doi2' => 2,
            'doi3' => 3,
            'doi4' => 4,
            'doi5' => 5,
        ],
    ], ['doi' => $_GET['doi'] ?? 5]); ?>
</div>
<p>This overview shows the maturity status of project data for TMO transfer.</p>

<?php
    $plant_ids = Plants::filterColumn($_GET['filter'] ?? 'all', 'id');

    $criteria = new CDbCriteria;
    //*** FILTERING IS CURRENTLY HARDCODED - CONNECT THE FOLLOWING SETTINGS TO BUTTONS ON THE TOOLBAR *** */
    if (true)   // has invalid tmo_effective_date
        $criteria->addCondition('(`tmo_effective_date`="" OR `tmo_effective_date`="0000-00-00" OR `tmo_effective_date` is NULL)');
    if (isset($_GET['doi']) && $_GET['doi'] != 'all')   // has given doi
        $criteria->addColumnCondition(['doi' => $_GET['doi'] ?? 5]);
    if (true)   // belongs to filtered plants
        $criteria->addInCondition('plant_id', $plant_ids);
    if (false)   // has DoI5 approval
        $criteria->addCondition('exists (select 1 from projects_tags pt where pt.projects_id=t.id AND pt.tag="5" AND pt.category="approval")');

    $dataProvider = new CActiveDataProvider('Projects', [
        'criteria' => $criteria,
        'sort' => array(
            'defaultOrder' => 'doi DESC',
        ),
        'pagination' => false,
    ]);?>

<div class="overflow">
    
<?php $this->widget('bootstrap.widgets.TbGridView', [
    'dataProvider' => $dataProvider,
    'columns' => [
        'id',
        [
            'name' => 'Actions',
            'value' => function($data) {
                $items = [];
                $items[] = ['label' => 'Set TMO effective date to now ('.date('Y-m-d').')', 'url' => ['projects/TmoEffectiveData', 'id' => $data->id, 'cmd' => 'setNow', 'returnUrl' => Yii::app()->createUrl('Plants/tmoPrepAnalysis')]];
            
                // add options for the last six month to the menu
                for ($i = 1; $i < 6; $i++) {
                    $timestamp = mktime(0, 0, 0, date('n') - $i, 1);
                    $str = date('F', $timestamp);
                    $items[] = ['label' => "Set TMO effective date to $str", 'url' => ['projects/TmoEffectiveData', 'id' => $data->id, 'cmd' => 'setDate', 'value' => $timestamp, 'returnUrl' => Yii::app()->createUrl('Plants/tmoPrepAnalysis')]];
                }
                $items[] = ['label' => "Set TMO effective date to end date ($data->end_date)", 'url' => ['projects/TmoEffectiveData', 'id' => $data->id, 'cmd' => 'setEnddate', 'returnUrl' => Yii::app()->createUrl('Plants/tmoPrepAnalysis')]];
                $items[] = ['label' => 'Edit TMO date', 'url' => ['projects/update', 'id' => $data->id]];
                $items[] = ['label' => 'Show project', 'url' => ['projects/view', 'id' => $data->id]];
                $items[] = ['label' => 'Approval for project', 'url' => ['projects/approval', 'id' => $data->id]];

                $this->widget('bootstrap.widgets.TbButtonGroup', [
                    'size' => 'mini', 
                    'type' => 'null', 
                    'htmlOptions' => ['class' => 'filter-btn'],
                    'buttons' => [
                        ['label' => '', 'items' => $items,
                    ],
                    ],
                ]);
            },
        ],
        [
            'name' => 'Name',
            'value' => function($data) {
                echo CHtml::link($data->name, ['projects/view', 'id' => $data->id]);
                echo " ";
                echo CHtml::link('<i class="icon-pencil"></i>', ['projects/update', 'id' => $data->id]); 
            },
        ],
        [
            'name' => 'Approval',
            'value' => function($data) {
                foreach ($data->tags as $tag) {
                    if ($tag->category == 'approval')
                        echo Ytk::EncodeSuccess("DoI$tag->tag");

                }
            },
        ],
        'doi',
        'end_date',
        'tmo_effective_date',
        'IsTmoDateValid:boolean:TMO Date Valid',
        [
            'name' => 'issue',
            'value' => function($data) {
                if ($data->tmo_effective_date == "")
                    echo "empty tmo effective date";
                else if ($data->tmo_effective_date == "0000-00-00")
                    echo "improper tmo effective date";
            },
        ],
    ]]);?>
</div>

<h2>Analysis Analysis</h2>
<li>Total Number of Projects: <?php echo Projects::model()->count(); ?></li>
<li>Projects with improper tmo_effective_date: <?php echo Projects::model()->count('`tmo_effective_date`="" OR `tmo_effective_date`="0000-00-00" OR `tmo_effective_date` is NULL'); ?> </li>
<li>Projects on doi5 with improper tmo_effective_date: <?php echo Projects::model()->count('`doi`=5 AND (`tmo_effective_date`="" OR `tmo_effective_date`="0000-00-00" OR `tmo_effective_date` is NULL)'); ?> </li>
<li><?php echo "Number of Projects with empty string as tmo_effective_date: ".Projects::model()->countByAttributes(['tmo_effective_date' => '']); ?></li>
<li><?php echo "Number of Projects with null as tmo_effective_date: ".Projects::model()->countByAttributes(['tmo_effective_date' => null]); ?></li>
<li><?php echo "Number of Projects with tmo_effective_date 2019: ".Projects::model()->count("YEAR(tmo_effective_date) = 2019"); ?></li>
<li><?php echo "Number of Projects with tmo_effective_date 2020: ".Projects::model()->count("YEAR(tmo_effective_date) = 2020"); ?></li>
<li><?php echo "Number of Projects with tmo_effective_date 2021: ".Projects::model()->count("YEAR(tmo_effective_date) = 2021"); ?></li>
<li><?php echo "Number of Projects with tmo_effective_date 2022: ".Projects::model()->count("YEAR(tmo_effective_date) = 2022"); ?></li>
<li><?php echo "Number of Projects with tmo_effective_date 2023: ".Projects::model()->count("YEAR(tmo_effective_date) = 2023"); ?></li>
