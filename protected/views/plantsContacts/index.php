<?php
/* @var $this PlantsContactsController */
/* @var $data PlantsContacts */

$this->breadcrumbs = array(
	'Plant Contacts',
);

$this->menu = array(
	array('label' => 'Create Plant Contact','url' => ['create']),
	array('label' => 'Manage Plant Contacts','url' => ['admin']),
    array('label' => 'Overview Plant Contacts','url' => ['overview']),
);
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Plant Contacts</h1>

<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', ['method' => 'GET', 'action' => ['PlantsContacts/index']]);

// Role Filter dropdown
echo CHtml::dropDownList(
    'roleFilter',
    $_GET['roleFilter'] ?? '', 
    PlantsContacts::listRoles(),
    [
        'prompt' => 'Filter by Role',
        'class' => 'input-xlarge',
        'style' => 'text-transform:capitalize;',
    ]
);

// Plant Filter Dropdown
echo CHtml::dropDownList(
    'plantFilter',
    $_GET['plantFilter'] ?? '',
    CHtml::listdata(
        Plants::model()->findAll(
            [
                'condition' => 'active = 1',
                'order' => 'name ASC',
            ]
        ),
        'id',
        'name',
    ), [
        'prompt' => 'Filter by Plant Name',
        'class' => 'input-xlarge',
    ]
);

// Submit button
$this->widget('bootstrap.widgets.TbButton', [
    'buttonType' => 'submit',
    'icon' => 'icon-filter customize-icon-label',
    'htmlOptions' => ['class' => 'btn-progrid-primary'],   
]);

echo CHtml::link(
    '<i class="icon-remove-circle customize-icon-label"></i> Reset filter',
    ['/PlantsContacts/index'],
    [
        'class' => 'btn btn-progrid-primary',
        'style' => 'margin-left: 5px',
        'icon' => 'remove-circle',
    ]);

$this->endWidget();

$this->widget('bootstrap.widgets.TbGridView', [
    'dataProvider' => $dataProvider,
    'type' => 'striped',
    'columns' => [
            'plants:Linkview',
            [
                'name' => 'Role',
                'value' => function ($data) {
                    $plantsContactsServices = new PlantsContactsService;

                    echo $plantsContactsServices->displayRoleAsString($data->role);
                },
            ],
            [
                'name' => 'Email',
                'value' => function ($data) {
                    echo $data->email;
                },
            ],
            'role_leader:boolean',
            'hasAccount:boolean',
        ],
        'pager' => [
            'class' => 'bootstrap.widgets.TbPager',
            'displayFirstAndLast' => true,
            'htmlOptions' => ['class' => 'pagination-progrid'],
        ],
    ])
?>
