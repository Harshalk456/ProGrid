<?php
/* @var $this PlantsContactsController */
/* @var $dataProvider CArrayDataProvider */
/* @var $roles array */
/* @var $division string */

$this->breadcrumbs = [
    'Plant Contacts' => ['index'],
    'Overview',
];

$this->menu = [
    ['label' => 'List Plant Contacts', 'url' => ['index']],
    ['label' => 'Create Plant Contact', 'url' => ['create']],
];
?>

<div class="pull-right">
    <?php 
        $buttons = [];
        foreach (Plants::filterKeyValue("all", 'id', 'name', Plants::plant) as $id => $name)
            $button[] = ['label' => $name, 'url' => ['plantsContacts/overview', 'division' => $id]];
        $this->widget('bootstrap.widgets.TbButtonGroup', [
            'size' => 'small',
            'type' => 'null',
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => [
                ['label' => 'Plants', 'url' => '#', 'active' => true, 'items' => $button],            
            ],
        ]);
        
        Pmp::createFilterButtons([
            'division' => Plants::getDivisionsFilter(),
        ], ['division' => $division]);
    ?>
</div>

<h1><?php echo Pmp::getModelIconImg($this); ?> Overview of Plant Contacts</h1>

<?php
// Define columns for TbGridView
$columns = [
    [
        'header' => 'Plant',
        'value' => function($data) {
            return CHtml::encode($data['plant']);
        },
    ],
];

// Dynamically create columns for each role
foreach ($roles as $role) {
    $columns[] = [
        'header' => CHtml::encode($role),
        'value' => function($data) use ($role) {
            if (isset($data['emails'][$role])) {
                return implode('<br>', $data['emails'][$role]);
            }
            return '<span style="color: red;">N/A</span>';
        },
        'type' => 'raw', // Allow HTML output
    ];
}

// Display data using TbGridView
$this->widget('bootstrap.widgets.TbGridView', [
    'id' => 'plants-contacts-grid',
    'dataProvider' => $dataProvider,
    'columns' => $columns,
]);
?>
