<?php $this->pageTitle = Yii::app()->name; ?>
<style>
    /* tweak the style for background image */
    .contents-topic {
        background-repeat: no-repeat; 
        background-position: right top;  
        background-size: 48px 48px; 
    }
</style>
<div class="homepage_background_banner">
    <div class="home-content">
        <div class="row">
            <div class="welcome-text-container">
                <h1>Welcome to <strong><?php echo CHtml::encode(Yii::app()->name); ?></strong></h1>
                <p>An in-house solution developed for master data, project tracking, <br> and factory information system.</p>
            </div>
        </div>
        <!-- Showing an error message which is stored in session and sent from the Temporary Users Controller -->
        <?php if (Yii::app()->session['temporaryUser']) : ?>
            <div class="alert alert-block alert-error fade in">
                <button type="button" class="close" data-dismiss="alert">×</button>
                <?php echo Yii::app()->session['temporaryUser']; ?>
            </div>
        <?php endif; ?>

        <!-- Removing session variable so that associated message does not get displayed -->
        <?php Yii::app()->session->remove('temporaryUser'); ?>

      <div class="row contents-lists">
        <div class="span2 contents-topic" style="background-image: url('images/icons/Factory_RGB_VB.svg');">
        <h2><?php echo Plants::getLocationCount();?></h2>
          <p>Plants<br>(live)</p>
          <p>
            <?php echo CHtml::link('Details', ['/plants'], ['class' => 'btn-sm btn-progrid-secondary']); ?>
          </p>
        </div>

            <div class="span2 contents-topic" style="background-image: url('images/icons/BU-ValvesandPumps-ATO-fast-delivery_sRGB_VB.svg');"> 
                <h2><?php echo number_format(PlantKpi::getKpiAggregation('sum', 139, null, 2023, 0), 0); ?> h</h2>
                <p>Booked Hours<br>(2023)</p>
                <p>
                    <?php echo CHtml::link('Details', ['/plants'], ['class' => 'btn-sm btn-progrid-secondary']); ?>
                </p>
            </div>

            <div class="span2 contents-topic" style="background-image: url('images/icons/General-Money-coins-bills_sRGB_VB.svg');"> 
            <h2><?php 
                $plants_ids = Plants::filterColumn('all', 'id', Plants::plant);
                echo number_format(PlantKpi::getKpiAggregation('sum', 208, $plants_ids, 2023, 0) / 1e6, 0); ?> Mio.€</h2>
            <p>Cost Center Cost<br>(2023)</p>
            <p>
                <?php echo CHtml::link('Details', ['/plants'], ['class' => 'btn-sm btn-progrid-secondary']); ?>
            </p>
            </div>
        </div><br>

        <div class="row contents-lists"> 
            <div class="span2 contents-topic" style="background-image: url('images/icons/Investor-relations-revenue_sRGB_VB.svg');">
                <h2><?php echo number_format(PlantKpi::getKpiAggregation('sum', 139, null, 2023, 0) /
                        PlantKpi::getKpiAggregation('sum', 138, null, 2021, 0) * 100, 1); ?> %</h2>
                <p>Utilization<br>(2023)</p>
                <p><?php echo CHtml::link('Details', [''], ['class' => 'btn-sm btn-progrid-secondary']); ?></p>
            </div>

            <div class="span2 contents-topic" style="background-image: url('images/icons/General-rocket_sRGB_VB.svg');">
                <h2><?php echo number_format(Projects::model()->count(['with' => 'plant', 'condition' => 'plant.active=1']), 0); ?></h2>
                <p>Projects<br>(live)</p>
                <p><?php echo CHtml::link('Details', ['/projects/index'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p>
            </div>

            <div class="span2 contents-topic" style="background-image: url('images/icons/Sustainability_goal_RGB_VB.svg');">
                <h2><?php
                    $dp = new CActiveDataProvider(Plants::model()->active());
                    $res = Projects::computeSavings($dp);
                    echo number_format($res['potential_by_year'] / 1e6, 2); ?> Mio.€
                </h2>
                <p>Savings Productivity<br>(live)</p>
                <p><?php echo CHtml::link('Details', ['/plants/savingsLx'], ['class' => 'btn-sm btn-progrid-secondary']); ?></p>
            </div>
        </div>

        <div class="row">
            <div class="yammer">
                <div class="yammer-title">
                    <span> Join our Yammer! community and get the latest news
                        <a href="https://web.yammer.com/main/groups/eyJfdHlwZSI6Ikdyb3VwIiwiaWQiOiIzMDAxNzAzNjI4OSJ9/all" class="text-center pull-right" target="_blank">Join here</a>
                    </span>
                </div>
                <div class="yammer-feed">
                    <iframe name="embed-feed" title="Yammer" src="https://web.yammer.com/embed/groups/eyJfdHlwZSI6Ikdyb3VwIiwiaWQiOiIzMDAxNzAzNjI4OSJ9?header=false&footer=true&theme=light&includeFeedInformation=false" style="border: 0px; overflow: hidden; width: 100%; height: 100%; min-height: 450px;"></iframe>
                </div>
            </div>

            <div class="help-link-container">
                <h2>Need Help?</h2>
                <h3>Browse our new <?php echo CHtml::link('online help page', ['site/page', 'view' => 'help']); ?></h3>
            </div>
        </div>
    </div>
</div>