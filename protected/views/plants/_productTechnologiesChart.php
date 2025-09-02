<?php
    // Filter to select production technologies
    $dataForSelect = CHtml::listdata(ProductionTechnologies::model()->findAll(
        ['order' => 'production_activity ASC, activity_name ASC']
    ),
        'production_technology_id',
        'activity_name',
        'production_activity'
    );
?>
<div class="row-fluid">
    <h3 class="span8">Production Technologies Overview in Tech-Matrix</h3></br>
    <div class="span4">
        <?php echo CHtml::dropDownList('product-technology-select', $technologyId, $dataForSelect, [
                'class' => 'span12',
                'id' => 'product-overview-technology-filter',
                'prompt' => 'Filter by production technology',
            ]); ?>
    </div>
</div></br>
<div class="row-fluid">
    <div class="span12">
    <?php if (empty($technologyId)) {
            // If there is no filter on production technology, we show by default all products for a plant
            $productsForTable = new CActiveDataProvider('ProductPlants', array(
                'criteria' => array(
                    'condition' => "plant_id='" . $plantId . "'",
                    'with' => ['product'],
                ),
                'sort' => array(
                    'defaultOrder' => 'product.name ASC',
                ),
                'pagination' => array(
                    'pageSize' => 10,
                ),
            ));

            // Different structure from the dataProvider must be adapted differently for the TbGridView widget
            $this->widget('bootstrap.widgets.TbGridView', array(
                'dataProvider' => $productsForTable,
                'type' => 'striped',
                'columns' => array(
                    array(
                        'name' => 'Product name',
                        'value' => function ($data) {
                            echo CHtml::link(CHtml::encode($data->product->name), array('products/view', 'id' => $data->product->id));
                        },
                    ),
                    array(
                        'name' => 'Quantity',
                        'value' => function ($data) {
                           echo $data->product->quantity;
                        },
                    ),
                    array(
                        'name' => 'Yearly booked hours',
                        'value' => function ($data) {
                           echo $data->product->yearly_booked_hours;
                        },
                    ),
                ),
            ));            
        } else {
            // If the filter is enabled, we select the booked hours for products and filter them according to plants and production technologies
            $productsForTable = new CActiveDataProvider('BookedHours', array(
                'criteria' => array(
                    'condition' => "plants_id='" . $plantId . "' AND production_technology_id='" . $technologyId . "'",
                    'with' => ['products'],
                ),
                'sort' => array(
                    'defaultOrder' => 'products.name ASC',
                ),
                'pagination' => array(
                    'pageSize' => 10,
                ),
            ));

            // We render the booked hours information in a TbGridView widget
            $this->widget('bootstrap.widgets.TbGridView', array(
                'dataProvider' => $productsForTable,
                'type' => 'striped',
                'columns' => array(
                    array(
                        'name' => 'Product name',
                        'value' => function ($data) {
                            echo CHtml::link(CHtml::encode($data->products->name), array('products/view', 'id' => $data->products->id));
                        },
                    ),
                    array(
                        'name' => 'Total Quantity',
                        'value' => function ($data) {
                           echo $data->products->quantity;
                        },
                    ),
                    array(
                        'name' => 'Total yearly booked hours',
                        'value' => function ($data) {
                           echo $data->products->yearly_booked_hours;
                        },
                    ),
                    array(
                        'name' => 'Booked hours for selected technology',
                        'value' => function ($data) {
                            echo $data->value;
                        },
                    ),
                ),
            ));
        } ?>
    </div>
</div>
<div class="row-fluid">
    <div class="span12">
        <canvas id="productsTechnology"></canvas>
    </div>
</div>
<?php 
    $labels = !empty($productTechnologies) ? array_values($productTechnologies[ProductsService::KEY_PRODUCT_LABELS]) : [];
    $datasets = !empty($productTechnologies) ? array_values($productTechnologies[ProductsService::KEY_PRODUCT_DATASETS]) : [];
?>

<script type="text/javascript">
    var productTechnologiesLabels = <?php echo json_encode($labels); ?>;
    var productTechnologiesData = <?php echo json_encode($datasets); ?>;
</script>
