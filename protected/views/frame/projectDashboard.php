<?php $this->pageTitle = Yii::app()->name; ?>
<div class="homepage_background_banner">
    <div class="home-content">

        <div class="row contents-lists">

            <div class="span2 contents-topic">
                <h2><?php echo number_format(Projects::model()->count(['with' => 'plant', 'condition' => 'plant.active=1']), 0); ?></h2>
                <p>Productivity Projects<br>(live)</p>
                <!-- <p><?php echo CHtml::link('Details', ['/plants/savingsLx'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p> -->
            </div>

            <div class="span2 contents-topic">
                <h2><?php
                    $dp = new CActiveDataProvider(Plants::model()->active());
                    $res = Projects::computeSavings($dp);
                    echo number_format($res['potential_by_year'] / 1e6, 2); ?> Mio.€
                </h2>
                <p>Savings Productivity<br>(live)</p>
                <!-- <p><?php echo CHtml::link('Details', ['/plants/savingsLx'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p> -->
            </div>
        </div>

    </div>
</div>