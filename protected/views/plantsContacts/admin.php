<?php
/* @var $this PlantsContactsController */
/* @var $data PlantsContacts */

$this->breadcrumbs = [
    'Plant Contacts' => ['index'],
    'Manage',
];

$this->menu = [
    ['label' => 'List Plant Contacts', 'url' => ['index']],
    ['label' => 'Create Plant Contact', 'url' => ['create']],
];
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Manage Plant Contacts</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('bootstrap.widgets.TbGridView', [
    'id' => 'plants-contacts-grid',
    'dataProvider' => $model->search(),
    'type' => 'striped',
    'filter' => $model,
    'pager' => [
        'class' => 'bootstrap.widgets.TbPager',
        'htmlOptions' => ['class' => 'pagination-progrid'],
        'displayFirstAndLast' => true,
    ],
    'columns' => [
        [
            'name' => 'Plant Name',
            'value' => 'CHtml::value($data, "plants.name")',
            'filter' => CHtml::activeTextField($model, 'plants_search'),
        ],
        'email',
        [
            'name' => 'role',
            'value' => function ($data) {
                $plantsContactsService = new PlantsContactsService;
                
                echo $plantsContactsService->displayRoleAsString($data->role);
            },
        ],
        'role_leader:boolean',
        [
            'type' => 'boolean',
            'name' => 'hasAccount',
            'visible' => !UserIdentity::hasRole('superadmin'),
        ],
        [
            'type' => 'raw',
            'name' => 'HasAccount',
            'value' => function ($data) {
                // try to find the email adress of the site controller. lookup if we have a user with the same email adress
                if ($data->hasAccount) {
                    echo CHtml::tag('span', ['data-toggle' => 'tooltip', 'title' => $data->email],
                        Ytk::encodeSuccess('account'));
                } else {
                    $role = "viewer";
                    if ($data->role === "site controller") {
                        $role = "sitecontroller";
                    }

                    $this->widget('bootstrap.widgets.TbButtonGroup', [
                        'size' => 'mini',
                        'htmlOptions' => ['class' => 'filter-btn'],
                        'buttons' => [
                            ['label' => 'Create Account', 'url' => ['user/createex', 'role' => $role, 'email' => $data->email, 'returnUrl' => Yii::app()->request->urlReferrer]],
                            ['label' => '', 'items' => [
                                ['label' => 'viewer', 'url' => ['user/createex', 'role' => 'viewer', 'email' => $data->email, 'returnUrl' => Yii::app()->request->urlReferrer]],
                                ['label' => 'manager', 'url' => ['user/createex', 'role' => 'manager', 'email' => $data->email, 'returnUrl' => Yii::app()->request->urlReferrer]],
                                ['label' => 'controller', 'url' => ['user/createex', 'role' => 'sitecontroller', 'email' => $data->email, 'returnUrl' => Yii::app()->request->urlReferrer]],
                            ]],
                        ],
                    ]);
                }
            },
            'visible' => UserIdentity::hasRole('superadmin'),
        ],
        [
            'class' => 'bootstrap.widgets.TbButtonColumn',
        ],
    ],
]);?>
