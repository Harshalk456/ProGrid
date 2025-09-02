<?php
    $this->breadcrumbs = array(
        'Technology Matrix' => ['index'],
        'Technology Matrix Charts',
    );

    $messageCounter = count($productsForChart['labels']) > 0 ? 'Your are viewing ' . count($productsForChart['labels']) . ' results' : '';
    
    // load plugin required for this page
    Yii::app()->ytk->register('chartjs');
?>

<h1><?php echo Pmp::getModelIconImg($this); ?> Technology Matrix Charts</h1>

<div class="row-fluid">
    <div class="modal modal-body span4 grid-box-contents" style="position:static;">
        <h3>Tech-Matrixes reported / Division</h3>
        <?php 
            $productsPerDivision = $productsService->getNumberOfProductsPerDivision();
            
            foreach ($productsPerDivision as $key => $product) {
                echo '<p class="span3"><b>' . $key . '</b> ' . $product . '</p>';
            } 
        ?>
    </div>
    <div class="modal modal-body span4 grid-box-contents" style="position:static;">
        <h3>Hours reported in ProGrid / Division</h3>
        <?php 
            $productsPerDivision = $productsService->getReportedHoursPerDivision();
        
            foreach ($productsPerDivision as $key => $product) {
                echo '<p class="span4"><b>' . $key . '</b> ' . $product . '</p>';
            } 
        ?>
    </div>
    <div class="modal modal-body span4 grid-box-contents" style="position:static;">
        <h3>Booked Internal Hours (GPR) / Division</h3>
        <?php
            $productsPerDivision = $productsService->getGprHoursPerDivision();
                
            foreach ($productsPerDivision as $key => $product) {
                echo '<p class="span4"><b>' . $key . '</b> ' . $product . '</p>';
            } 
        ?>
    </div>
</div>

<div class="row-fluid">
    <p><b>Filters:</b></p>
    <?php $form = $this->beginWidget('CActiveForm', ['method' => 'GET', 'action' => ['products/charts']]);

        // Region filter
        echo CHtml::dropDownList(
            'region',
            $_GET['region'] ?? '',
            CHtml::listdata(
                Plants::model()->findAll(
                    [
                        'select' => 'region',
                        'distinct' => true,
                        'order' => 'region ASC',
                    ]
                ),
                'region',
                'region'
            ), [
                'prompt' => 'Filter by Region',
                'class' => 'input-large input-chart',
            ]
        );

        // Business unit filter
        echo CHtml::dropDownList(
            'businessUnitId',
            $_GET['businessUnitId'] ?? '',
            Plants::filterColumn('all', 'name', Plants::BU),

            [
                'prompt' => 'Filter by Business Unit',
                'class' => 'input-xlarge input-chart',
            ]
        );

        // Division filter
        echo CHtml::dropDownList(
            'division',
            $_GET['division'] ?? '',
            Plants::filterColumn('all', 'name', Plants::division),
            [
                'prompt' => 'Filter by Division',
                'class' => 'input-large input-chart',
            ]
        );

        // Plant name filter
        echo CHtml::dropDownList(
            'plantId',
            $_GET['plantId'] ?? '',
            Plants::filterColumn('all', 'name', Plants::plant),
            [
                'prompt' => 'Filter by Plant Name',
                'class' => 'input-large input-chart',
            ]
        );

        // leading plant code filter
        echo CHtml::dropDownList(
            'leadingPlant',
            $_GET['leadingPlant'] ?? '',
            CHtml::listdata(
                ProductPlants::model()->findAll(
                    [
                        'select' => 'leading_plant_code',
                        'distinct' => true,
                        'order' => 'leading_plant_code ASC',
                    ]
                ),
                'leading_plant_code',
                'leading_plant_code'
            ), [
                'prompt' => 'Filter by Leading Plant Code',
                'class' => 'input-large input-chart',
            ]
        );

        // Product Group filter
        echo CHtml::dropDownList(
            'productGroupId',
            $_GET['productGroupId'] ?? '',
            CHtml::listdata(
                ProductGroups::model()->findAll(
                    [
                        'select' => 'product_group_name, product_group_id',
                        'distinct' => true,
                        'order' => 'product_group_name ASC',
                    ]
                ),
                'product_group_id',
                'product_group_name',
            ), [
                'prompt' => 'Filter by Product Group',
                'class' => 'input-large input-chart',
            ]
        );

        // Is cost Configured Filter
        echo CHtml::dropDownList(
            'costConfigured',
            $_GET['costConfigured'] ?? '',
            [
                '0' => 'No',
                '1' => 'Yes',
            ], [
                'prompt' => 'Is cost configured?',
                'class' => 'input-large input-chart',
            ]
        );

        // Submit button
        $this->widget('bootstrap.widgets.TbButton', [
            'buttonType' => 'submit',
            'icon' => 'icon-filter customize-icon-label',
            'label' => 'Filter',
            'htmlOptions' => [
                'class' => 'btn-progrid-primary',
                'style' => 'margin-bottom: 10px;',
            ],               
        ]);

        echo CHtml::link(
            '<i class="icon-remove-circle customize-icon-label"></i> Reset filter',
            ['/products/charts'],
            [
                'class' => 'btn btn-progrid-primary',
                'style' => 'margin-left: 5px; margin-bottom: 10px;',
                'icon' => 'remove-circle',
            ]);
           
        $this->endWidget();
        $this->widget('screenshotButton', [
            'buttonId' => 'btn-progrid-primary', 
        ]);
    ?>

    <div class="pull-right chart-counter"><b><?php echo $messageCounter; ?></b></div>

    <div class="span12">
        <canvas id="techMatrixCharts"></canvas>
    </div>
</div>

<div class="well">
  <h4>Production technologies used</h4>
  <p>
    <?php
        foreach ($productionTechnologies as $productionTechnology)  {
            echo $productionTechnology . '<br/>';
        } 
    ?>
  </p>
</div>

<script type="text/javascript">
    var filteredProductsLabel = <?php echo json_encode($productsForChart['labels']); ?>;
	var filteredProductsHours = <?php echo json_encode($productsForChart['booked_hours']); ?>;
	var filteredProductsQuantities = <?php echo json_encode($productsForChart['quantities']); ?>;    
</script>

<script src="js/products/productCharts.js"></script>
