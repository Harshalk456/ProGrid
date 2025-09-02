<?php
/* @var $this ProjectsController */
/* @var $projects Projects (array) */

$this->breadcrumbs = [
    'Projects' => ['index'],
    $model->name => ['view', 'id' => $model->id],
    'Translation'
];
?>

<div class="row">
	<div class="span6">
		<h1><?php echo Pmp::getModelIconImg($this); ?> AI-Services: Translation</h1>
	</div>
	<div class="pull-right">
        <?php $buttons = [];
        foreach ($languages as $lan) {
            $buttons[] = [
                    'label' => $lan, 
                    'url' => ['aitranslate', 'id' => $model->id, 'targetLanguage' => $lan]
                ];
        }
        $this->widget('bootstrap.widgets.TbButtonGroup', array(
                    'size' => 'small',
                    'type' => 'null',
                    'htmlOptions' => ['class' => 'filter-btn'],
                    'buttons' => //$buttons, 
                        [['label' => 'Language', 'items' => $buttons]],
                )); 
        ?>
    </div>
</div>
<div class="alert alert-info""><i>
    This experimental view shows how AI service provides a translated summary of project. The service 
    is meant to be useful but there is no guarantee that the translation is proper and complete, especially 
    technical terms are subject to errors. The output is generated on every query and changes bit on reload.
    It was observed that the generated content sometimes misses information which are in the original project brief.
</i></div>

<?php
    // generate and render the output
    $md = new CMarkdown;
    echo $md->transform($translation);
?>