<?php /* @var $this Controller */ ?>
<!DOCTYPE html>
    <html>
        <head>
            <?php echo Yii::app()->bootstrap->init();?>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
            <meta name="language" content="en">
            <link rel="preload" as="font" type="font/woff2" href="./fonts/open-sans-v18-latin-regular.woff2" crossorigin>
            <!-- blueprint CSS framework -->
            <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/screen.css" media="screen, projection">
            <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/print.css" media="print">
            <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/simplemde.min.css">
            <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/main.css">
            <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/form.css">
            <link rel="icon" type="image/png" sizes="16x16" href="./images/Progrid-favicon.png" alt="ProGrid">
           
            <title><?php echo CHtml::encode($this->pageTitle); ?></title>
        </head>