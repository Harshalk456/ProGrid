<?php
/* @var $this ProjectsController */
/* @var $model Projects */

/**
 * A local helper function to render the usecase selection widget with the same template. It shortens the code
 * and makes sure that all selectors look the same
 * @param $controller, usually just pass $this to provide the current controller
 * @param $model the current Projects instance
 * @param $form_id string must be a unique id of the <form> to be created
 * @param $label string the text label to be displayed before the dropdown
 * @param $usecases list of models as return by call to findAll (and similar) function of CActiveRecord 
 */
function createUsecaseWidget($controller, $model, $form_id, $label, $usecases) {
    echo CHtml::openTag('div', ['class' => 'span4']).PHP_EOL;
        $form = $controller->beginWidget('CActiveForm', [
            'id' => $form_id,
            'enableAjaxValidation' => false,
            'action' => Yii::app()->createUrl('projects/createUsecase', ['id' => $model->id]), // <-- this is a custom action, as tag creating shall be handled by ProjectsController
        ]);
        $puc = new ProjectsUsecases();
        $puc->projects_id = $model->id;
        echo CHtml::openTag('div', ['class' => 'control-group']);
        // echo "&nbsp;$label:&nbsp;";
        echo $form->dropDownList($puc, 'usecases_id', 
            CHtml::listData($usecases, 'usecases_id' , 'name'),
            ['class' => 'span7', 'style' => 'margin-bottom:0px;']);
        // echo '<div class="btn-group">';
        $controller->widget('bootstrap.widgets.TbButton', [
            'buttonType' => 'submit',
            'label' => "$label: Add",
            'htmlOptions' => ['class' => 'btn btn-progrid-primary span5'],
        ]);
        echo CHtml::closeTag('div').PHP_EOL;    
        $controller->endWidget(); 
    echo CHtml::closeTag('div').PHP_EOL;    
}
?>

<h2><?php echo Pmp::getModelIconImg('Usecases'); ?> Tagging by Usecase</h2>
<?php 
    echo '<div class="pull-right">'.Ytk::encodeWarning($model->getTagSanity()).'</div>';
    foreach ($model->usecases as $usecase) {
        echo '<div class="btn-group" id="usecase' . $usecase->usecases_id . '">';    
        echo CHtml::link($usecase->name, ['usecases/view', 'id' => $usecase->usecases_id], ['class' => 'btn btn-success']);
        echo CHtml::ajaxButton('X',
            Yii::app()->createUrl('projects/deleteUsecase'), // Yii URL
            array(
                'type' => 'POST',
                'data' => 'js: '.json_encode(['delete' => 1, 'usecases_id' => $usecase->usecases_id, 'projects_id' => $model->id]), 
                'success' => 'function(html) { $("#usecase' . $usecase->usecases_id . '").remove(); }',
            ), // jQuery selector
            ['class' => 'btn btn-mini btn-progrid-secondary']
        );
        echo '</div>';
    }?>
<br><br>

<div class="row-fluid">
    <?php 
    createUsecaseWidget($this, $model, 'projectsx-tags-three', 'Lean', Usecases::model()->findAllByAttributes(['digi_stage' => 'L']));
    createUsecaseWidget($this, $model, 'projectsx-tags-four', 'Digi', Usecases::model()->findAllByAttributes(['digi_stage' => ['0','1','2','3','4','5','6']]));
    createUsecaseWidget($this, $model, 'projectsx-tags-five', 'Auto', Usecases::model()->findAllByAttributes(['digi_stage' => 'A']));
    ?>   
</div>
<div class="row-fluid">
    <?php 
    if ($model->projects_types_id == 8)
        createUsecaseWidget($this, $model, 'projectsx-tags-six', 'OT Sec', Usecases::model()->findAllByAttributes(['digi_stage' => 'C']));    
    if ($model->projects_types_id == 4)
        createUsecaseWidget($this, $model, 'projectsx-tags-seven', 'Sust.', Usecases::model()->findAllByAttributes(['digi_stage' => 'S']));    
    if ($model->projects_types_id == 5)
        createUsecaseWidget($this, $model, 'projectsx-tags-eight', 'LTA', Usecases::model()->findAllByAttributes(['digi_stage' => 'L'])); 
    ?>   
</div>
