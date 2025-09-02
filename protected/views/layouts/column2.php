<?php /* @var $this Controller */ ?>
<?php $this->beginContent('//layouts/main'); ?>
<div class="row">
    <div id="maincontent" class="span9">
        <?php foreach ($this->messages as $msg): ?>
        <div class="alert">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?php echo $msg; ?>
        </div>
        <?php endforeach; ?>
        <div id="content">
            <?php echo $content; ?>
        </div><!-- content -->
    </div>
    <div id="sidecontent" class="span3">
        <button id="layouttoggle" class="btn btn-primary pull-right" style="padding:2px; padding-top:8px; padding-bottom:8px; margin-top:20px;"><span id="arrowicon" class="icon-arrow-right icon-white"></span>|</button>
        <div id="sidebar">
        <?php
            $this->beginWidget('zii.widgets.CPortlet', array(
                'title' => 'Operations',
            ));
            $this->widget('bootstrap.widgets.TbMenu', array(
                'items' => $this->menu,
                'htmlOptions' => ['class' => 'operations'],
            ));
            $this->endWidget();
        ?>
        </div><!-- sidebar -->
    </div>
</div>
<script>
    $(document).ready(function() {
        $("#layouttoggle").click(function(event) {
            event.preventDefault();
            $("#maincontent").toggleClass("span9");
            $("#maincontent").toggleClass("span11");
            $("#sidecontent").toggleClass("span3");
            $("#sidecontent").toggleClass("span1");
            $("#arrowicon").toggleClass("icon-arrow-right");
            $("#arrowicon").toggleClass("icon-arrow-left");
            $("#sidebar").toggle();
            return false;
        });
    });
</script>
<?php $this->endContent(); ?>