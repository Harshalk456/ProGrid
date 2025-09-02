<?php
/* @var $this PlantsContactsController */
/* @var $data PlantsContacts */

$this->breadcrumbs = [
    'Plant Contacts' => ['index'],
    $model->plants_contacts_id,
];

$this->menu = [
    ['label' => 'List Plant Contacts', 'url' => ['index']],
    ['label' => 'Create Plant Contact', 'url' => ['create']],
    ['label' => 'Update Plant Contact', 'url' => ['update', 'id' => $model->plants_contacts_id]],
    ['label' => 'Delete Plant Contact', 'url' => '#', 'linkOptions' => ['submit' => ['delete', 'id' => $model->plants_contacts_id], 'confirm' => 'Are you sure you want to delete this item?']],
    ['label' => 'Manage Plant Contacts', 'url' => ['admin']],
];
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> View Plant Contacts #<?php echo $model->plants_contacts_id; ?></h1>

<?php $this->widget('bootstrap.widgets.TbDetailView', [
    'data' => $model,
    'attributes' => [
        'plants_contacts_id',
        'plants:Linkview',
        'email',
        [
            'label' => 'Role',
            'type' => 'raw',
            'value' => function ($model) {
                $plantsContactsService = new PlantsContactsService;

                return $plantsContactsService->displayRoleAsString($model->role);
            },
        ],
        'role_leader:boolean',
    ],
]);?>
