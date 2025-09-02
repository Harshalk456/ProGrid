<?php
/* @var $this ProjectsController */
/* @var $model Projects */

$this->breadcrumbs = array(
    'Projects' => ['index'],
    $model->name,
);

$this->getMenu($model);

// customize the page title to include the project name, especially to show project title if a hyperlink is created
$this->pageTitle = "ProGrid - Project View - $model->name";

// load plugin required for this page
Yii::app()->ytk->register('mermaid');
?>

<div class="row">
	<div class="span7">
    	<h1><?php echo Pmp::getModelIconImg($this)." $model->name"; ?></h1>
	</div>
	<div class="pull-right">
		<?php $this->widget('ytk.ytkminipager', array(
            'model' => 'Projects',
            'buttonSize' => 'small',
            'htmlOptions' => ['class' => 'filter-btn'],
            'item' => $model,
            'url' => 'Projects/view',
        ));?>
		<br>
		<?php echo "Status: " . ProjectsMilestones::getStatusMarkup($model->status); ?>
        <?php $this->widget('bootstrap.widgets.TbButtonGroup', [
            'size' => 'small', // null, 'large', 'small' or 'mini'
			'encodeLabel' => false,
            'htmlOptions' => ['class' => 'filter-btn'],
            'buttons' => [
                [	
					'label' => Pmp::getFavoriteIcon(UserSettings::isFavorite($model->id, 'projects')),
					'url' => ['UserSettings/toggleFavorite', 'category' => 'projects', 'object_id' => $model->id,
					'encodeLabel' => false,
					'returnUrl' => Yii::app()->request->requestUri, 
			], ],
            ],
        ]); ?>
	</div>
</div>

<?php $this->widget('bootstrap.widgets.TbDetailView', array(
    'data' => $model,
    'attributes' => array(
        array(
            'label' => 'Plant', 
            'type' => 'raw', 
            'value' => function ($data) {
                return CHtml::link($data->plant->name, array('/plants/view', 'id' => $data->plant->id)) . ", " . $data->plant->country . ", " . $data->plant->divisionname;
            }),
        'projectsTypes.name:text:Project Type',
        array(
            'label' => 'Project Dates', 
            'value' => function ($data) {
                return "Start: $data->start_date | End: $data->end_date | TMO: $data->tmo_effective_date | Update: $data->change_date";
            }),
        // 'desc_initial:MD',
        // 'desc_approach:MD',
        // 'desc_objectives:MD',
        'doiMarkup',
        'data_url:link',
        array(
            'label' => 'Cost Reduction', 
            'value' => function ($data) {
                return "target: " . number_format($data->cost_target, 2) . " € | actual: " . number_format($data->cost_actual, 2) . " €";
            }),
        array(
            'label' => 'Invest', 
            'value' => function ($data) {
                return "planned: " . number_format($data->invest_planned, 2) . " € | realized: " . number_format($data->invest_realized, 2) . " €";
            }),
        'active:boolean',
        'isSealed:boolean',
    ),
));?>

<?php if ($model->notes != "") {
    // echo CHtml::tag('div', ['class' => 'well'], $markdown->transform($model->notes));
}
    // create one textual report of the projects rather than this lean slices
    $markdown = new CMarkdown;
    $str = 
        ($model->desc_initial != "" ? "# Initial Situation\n$model->desc_initial\n" : "").
        ($model->desc_approach != "" ? "# Approach\n$model->desc_approach\n" : "").
        ($model->desc_objectives != "" ? "# Objectives\n$model->desc_objectives\n" : "").
        ($model->notes != "" ? "# Notes\n$model->notes\n" : "");

        // generate the markdown content
        $str = $markdown->transform($str);

        // Use regular expressions to replace the headings h1->h3, h2->h4, h3->h5
        $str = preg_replace('/<h3>(.*?)<\/h3>/', '<h5>$1</h5>', $str);
        $str = preg_replace('/<h2>(.*?)<\/h2>/', '<h4>$1</h4>', $str);
        $str = preg_replace('/<h1>(.*?)<\/h1>/', '<h3>$1</h3>', $str);
        
        // render the box
        echo CHtml::tag('div', ['class' => 'row-fluid'], CHtml::tag('div', ['class' => 'span12'], $str));
?>
<hr>

<?php $this->renderPartial('_viewtags', ['model' => $model]); ?>
<?php $this->renderPartial('_viewdoi', ['model' => $model]); ?>
<?php $this->renderPartial('_viewkpi', ['model' => $model]); ?>
<?php $this->renderPartial('_viewmilestones', ['model' => $model]); ?>

<?php
// render the approval and DoI change history only for selected users
if (UserIdentity::hasRole(['preview', 'superadmin'])) {

    echo CHtml::tag('h2', [], Pmp::getModelIconImg('ProjectsTags')."DoI History");
    // get the list change entries for this project sorted by date
    $criteria = new CDbCriteria;
    $criteria->addColumnCondition(['projects_id' => $model->id]);
    $dp_approvals = new CActiveDataProvider('ProjectsTags', ['criteria' => $criteria]);
    
    // render a simple gridview tables to show the doi history
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'doi-history',
        'type' => 'striped',
        'dataProvider' => $dp_approvals,
        'columns' => [
            'category',
            'tag',
            'change_date',
        ],
    ));
}
