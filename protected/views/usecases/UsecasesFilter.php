<?php
/* @var $this UsecasesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = array(
    'Usecases' => ['index'],
    'Dependencies'
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Use-cases Filter</h1>

<?php
// Planning of visual elements and views
// Without mermaid Display and sort the following Topics

// -	Group all usecases by
//      o	of the respective maturity Levels in a textual table
//      o	order dispatching type CTO,ETO,Proj.
//      o	By field of Action: All digi, Automation, collabroation, and sustainability usecases
//      o	By Department tag
//      o	By grouping tag (e.g. the IIoT, paperless, etc. cluster)
// -	List all „root“ usecases (those which are the source of other dependencies) --> ok
// -	List all „stand alone“ use-cases (without Connection)                       --> ok
// -	List in a table for (possible with Aggregation of potential)
//      o	Backtrack for a given use-case all pre-requisits
//      o	Propage for a given use-case all dependent usecases

// Show dependencies in a left-right graph (more Roadmap than dependency graph)

// It seems that all those sorint is easier and more transparent than a total view of a dependency graph
?>

<?php
    // load all usecases into cache
    $dataProvider->getPagination()->pageSize = 500;
    $alluc = $dataProvider->getData();

    // run through different evaluation procedures
    $rootcases = [];
    $depcases = [];
    $standalone = [];
    $intermediate = [];
    $automation = [];
    $potential_ranking =[];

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
?>

<?php // show plants in different ways on tabs; NOTE: We pass $dataProvider to all views but most views use a custom data query!
    $this->widget('bootstrap.widgets.TbTabs', array(
        'type' => 'tabs',
        'placement' => 'top',
        'tabs' => array(
            array(
                'label' => 'Root cases',
                'content' => $this->widget('bootstrap.widgets.TbGridView', ['dataProvider' => new CArrayDataProvider($rootcases)], true),
                'active' => true,
            ),
            array(
                'label' => 'Dependent cases',
                'content' => $this->widget('bootstrap.widgets.TbGridView', ['dataProvider' => new CArrayDataProvider($depcases)], true),
                // 'active' => true,
            ),
            array(
                'label' => 'Intermediate cases',
                'content' => $this->widget('bootstrap.widgets.TbGridView', ['dataProvider' => new CArrayDataProvider($intermediate)], true),
                // 'active' => true,
            ),
            array(
                'label' => 'standalone cases',
                'content' => $this->widget('bootstrap.widgets.TbGridView', ['dataProvider' => new CArrayDataProvider($standalone)], true),
                // 'active' => true,
            ),
            array(
                'label' => 'Automation cases',
                'content' => $this->widget('bootstrap.widgets.TbGridView', ['dataProvider' => new CArrayDataProvider($automation)], true),
                // 'active' => true,
            ),
            array(
                'label' => 'Potentials',
                'content' => $this->widget('bootstrap.widgets.TbGridView', ['dataProvider' => new CArrayDataProvider($potential_ranking)], true),
                // 'active' => true,
            ),
        ),
    ));
?>

<script>
// for this special view, we overwrite the width to use the full window
$('document').ready() {
    $('.container').css('width','100%');
    // xpath /html/body/div[2]
}
</script>

