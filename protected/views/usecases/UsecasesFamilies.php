<?php
/* @var $this UsecasesController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = [
    'Usecases' => ['index'],
    'Dependencies'
];
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Use-cases Filter</h1>

<?php
    // load all usecases into cache
    $dataProvider->getPagination()->pageSize = 500;
    $alluc = $dataProvider->getData();
    $tags2 = array_column($alluc, 'tags');
    $all_tags = [];
    foreach ($alluc as $uc) {
        $tags = json_decode($uc->tags, true);
        if (is_array($tags))
            foreach ($tags as $tag) {
                if (array_key_exists($tag, $all_tags))
                    $all_tags[$tag] += 1;
                else
                    $all_tags[$tag] = 1;
            }
    }

    $tabs = [];
    $active = true;
    foreach ($all_tags as $k => $tag) {
        $tabs[] = [
            'label' => $k,
            'content' => $this->widget('bootstrap.widgets.TbGridView', [
                'dataProvider' => new CActiveDataProvider('Usecases', [
                    'criteria' => [
                        'condition' => "tags LIKE '%$k%'",
                    ],
                ]),
                'columns' => [
                    [
                        'name' => 'Name', 
                        'type' => 'raw', 
                        'value' => function ($data) {
                            return CHtml::link($data->name, array('/usecases/view', 'id' => $data->usecases_id));
                    }],
                    'digiStage',
                    'tags',
                    'total_potential:Eur',
                ],                    
            ], true),
            'active' => $active,
        ];
        $active = false;
    }
    $this->widget('bootstrap.widgets.TbTabs', [
        'type' => 'tabs',
        'placement' => 'top',
        'tabs' => $tabs,
    ]);
?>