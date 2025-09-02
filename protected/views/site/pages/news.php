<?php $this->breadcrumbs = ['News'];?>

<?php
// just add news entries as pairs date/body to the table; it will be sorted by date.
// date must be recognized by php as a date to sort for; body is html with the news entry
// use h5 as headline markup for a small header; hyperlinks are possible and welcome
$news = [
    [
        'date' => '2023-09-15',
        'body' => '<h5>V2.3.2: News System</h5>Lauched the News and Updates feature'
    ],
    [
        'date' => '2023-09-02',
        'body' => 
            'Thinking about news. Lets test a link '.CHtml::link('here', $this->createUrl('plants/index')).'<br>'.
            'Link to hygiene '.CHtml::link('Dashboard', $this->createUrl('plants/savingsLx', ['scope' => 98, 'group' => 'division', 'project_types' => '[7]']))
    ],
    [
        'date' => '2023-09-03',
        'body' => 'Added automatic sorting of news',
    ],
    [
        'date' => '2023-09-14',
        'body' => '<h5>V2.3.1 is live</h5>Security patches',
    ],
    
];

usort($news, function($a,$b) {
    return $b['date'] <=> $a['date'];
});

$dataProvider = new CArrayDataProvider($news, [
    'keyField' => 'date',
    'pagination' => array(
        'pageSize' => 5,
    ),
]);        
$this->widget('bootstrap.widgets.TbGridView', [
    'dataProvider' => $dataProvider,
    'template' => "{items}\n{pager}",
    'columns' => [
        'date:date:Published',
        'body:html:Message'
    ]]
);
