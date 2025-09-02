<?php
/* @var $this ProductsController */
/* @var $model Products */

    //Allow only logged in users to see the breadcrumbs and menu
    if (!Yii::app()->user->isGuest) {
        $this->breadcrumbs = array(
            'Technology Matrix' => ['index'],
            'Add new',
        );

        $this->menu = [
            ['label' => 'Add New Technology Matrix', 'url' => ['create']],
            ['label' => 'List Technology Matrixes', 'url' => ['index']],
            ['label' => 'Technology Matrixes Charts', 'url' => ['charts']],
        ];
    }
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Add New Technology Matrix Entry</h1>

<?php $this->renderPartial('_form', array('model' => $model, 'productPlantModel' => $productPlantModel));?>