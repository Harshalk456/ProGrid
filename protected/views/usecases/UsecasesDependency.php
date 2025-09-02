<?php
/* @var $this UsecasesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
    'Usecases' => ['index'],
    'Dependencies'
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Use-cases Dependency Graph</h1>

<?php Yii::app()->ytk->register('mermaid'); ?>

<div class="pull-right">
    <button id="zoomin" class="btn btn-progrid-primary">+</button> <button id="zoomout" class="btn btn-progrid-primary">-</button>
</div>

<div class="mermaid" id="diagram">
    <?php 
        echo "graph TB\n";
        $max_title_len = 40;
        $max_usecases = 200;
        foreach (Usecases::getMaturityLevel() as $level => $label) {
            $usecases = Usecases::model()->findAllByAttributes(['digi_stage' => $level]);

            if (count($usecases)>0) {
                echo "\tsubgraph $label\n";

                foreach ($usecases as $uc) {
                    // skip usecases without relations
                    if ($uc->isStandalone())
                        continue;
                    // firstly we must purify the name
                    $name = preg_replace("/[^a-zA-Z0-9\/ ]/","",$uc->name);
                    if (strlen($name)>$max_title_len) $name = substr($name,0,$max_title_len);
                    echo "\t$uc->usecases_id[$name]\n";
                    if ($uc->usecases_id>$max_usecases) break;
                }
                echo "\tend\n";
            }
        }

        // walk through the dependencies
        $usecases = Usecases::model()->findAll();
        foreach ($usecases as $uc) {
        //    echo "\n$uc->usecases_id[$uc->name]\n";
            foreach ($uc->source as $dest) {
                if ($dest->relation === "depends")
                    echo "\t$uc->usecases_id --> $dest->dest_usecases_id\n";
                if ($dest->relation === "supports")
                    echo "\t$uc->usecases_id -.-> $dest->dest_usecases_id\n";
            }
        }
    ?>
</div>

<script>
    $('#zoomin').on('click', function() {
        var z = $('#diagram').css('zoom');
        $('#diagram').css('zoom', z*1.1);
    });
    $('#zoomout').on('click', function() {
        var z = $('#diagram').css('zoom');
        $('#diagram').css('zoom', z/1.1);
    });
</script>

<h2>Backtracking Usecase X</h2>
<?php echo "Filter is ".($_GET['filter'] ?? "none"); ?>

<?php
    // load all usecases into cash
    $alluc = Usecases::model()->findAll();

    $rootcases = [];
    $depcases = [];
    $standalone = [];
    $intermediate = [];
    $automation = [];
    foreach ($alluc as $uc) {
        $entry = [];
        $entry['id'] = $uc->usecases_id;
        $entry['name'] = $uc->name;
        $entry['potential'] = $uc->total_potential;
        if (count($uc->destination)>0) {
            $depcases[] = $entry;
            if (count($uc->source)>0) {
                $intermediate[] = $entry;
            }
        }
        if (count($uc->destination) == 0) {
            $rootcases[] = $entry;
            if (count($uc->source) == 0) {
                $standalone[] = $entry;
            }
        }
        if (in_array('Automation', $uc->scope))
            $automation[] = $entry;

    }

    echo CHtml::tag('h1', [], 'All root cases (one can start with them)');
    $adp = new CArrayDataProvider($rootcases);
    $this->widget('bootstrap.widgets.TbGridView', [
        'dataProvider' => $adp,
        'pager' => [
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
        ],
]);
    
    echo CHtml::tag('h1', [], 'All dependent cases');
    $adp = new CArrayDataProvider($depcases);
    $this->widget('bootstrap.widgets.TbGridView', [
        'dataProvider' => $adp,
        'pager' => [
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
        ],
    ]);

    echo CHtml::tag('h1', [], 'All intermediate cases');
    $adp = new CArrayDataProvider($intermediate);
    $this->widget('bootstrap.widgets.TbGridView', [
        'dataProvider' => $adp,
         'pager' => [
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
        ],
]);

    echo CHtml::tag('h1', [], 'Stand alone cases');
    $adp = new CArrayDataProvider($standalone);
    $this->widget('bootstrap.widgets.TbGridView', [
        'dataProvider' => $adp,
         'pager' => [
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
        ],
]);

    echo CHtml::tag('h1', [], 'Automation cases');
    $adp = new CArrayDataProvider($automation);
    $this->widget('bootstrap.widgets.TbGridView', [
        'dataProvider' => $adp,
         'pager' => [
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
        ],
]);


    foreach ($alluc as $uc) {
        if (!$uc->isRoot()) 
            continue;

        // do something
        break;
    }
?>

<?php
    $potential_ranking =[];
    foreach ($alluc as $uc) {
        $ucl = [];
        $rels = [];
        $uc->traverseDependent($ucl, $rels);
        $potential = 0;
        foreach ($ucl as $c)
            $potential+=$c->total_potential;
        // if (count($ucl)>1)
        //     echo "$uc->usecases_id: $uc->name has ".(count($ucl)-1)." depended usecases with potential $potential EUR.\n";
        $potential_ranking[] = ['id' => $uc->usecases_id, 'name' => $uc->name, 'usecase_count' => (count($ucl)-1), 'potential' => $potential];
    }
    echo CHtml::tag('h1', [], 'Potentials');
    $adp = new CArrayDataProvider($potential_ranking);
    $this->widget('bootstrap.widgets.TbGridView', [
        'dataProvider' => $adp,
        'pager' => [
            'class' => 'bootstrap.widgets.TbPager',
            'htmlOptions' => ['class' => 'pagination-progrid'],
        ],
    ]);  
?>
<script>
// for this special view, we overwrite the width to use the full window
$('document').ready() {
    $('.container').css('width','100%');
    // xpath /html/body/div[2]
}
</script>

