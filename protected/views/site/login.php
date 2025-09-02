<?php $this->renderPartial('application.views.layouts.header') ?>

<body>

    <?php
    /* @var $this SiteController */
    /* @var $model LoginForm */
    /* @var $form CActiveForm  */

    $this->pageTitle = Yii::app()->name . ' - Login';
    ?>
    <div class="login-section">
        <!-- login-section starts -->
        <div class="container-login" style="background-image: url('images/geaworldmap.png');">
            <!-- container-login starts -->
            <div class="row wrap-login">
                <span class="login-form-logo">
                    <img src="<?php echo Yii::app()->request->baseUrl; ?>/images/logo.png" class="logo-image">
                </span>
                
                <!-- because we are using old bootstrap, we need an offset between the column, and it must only be visible on desktop -->
                <div class="span4">
                    <div class="container-login-form-btn">
                        <?php echo CHtml::link('Single Sign On with GEA Account', ['/site/loginWithMicrosoftAccount'], ['class' => 'login-form-btn']); ?>
                    </div>
                    <div class="input-login-id-row">
                        <p>Click the button above to be signed in with your GEA Microsoft Account.</p>
                        <p><b>This Login method works regardless if you have an account registered in ProGrid or not.</b></p>
                        <p>If you wish to change your user permissions after registration, send us an email to <a href="mailto:progrid@gea.com">progrid@gea.com</a>.</p>
                    </div>
                </div>
                <div class="span2 visible-desktop visible-tablet"></div>
                <div class="span4" id="login_form">
                    <?php echo CHtml::tag('span', ['id' => 'togglebutton', 'class' => 'login-form-btn'], 'Login with Username/Password'); ?>
                    <?php $form = $this->beginWidget('CActiveForm', array(
                        'id' => 'login-form',
                        'enableClientValidation' => true,
                        'htmlOptions' => ['hidden' => 'true'],
                        'clientOptions' => array(
                            'validateOnSubmit' => true,
                        ),
                    )); ?>

                    <!-- Showing an error message which is stored in session and sent from the Temporary Users Controller -->
                    <?php if (Yii::app()->session['temporaryUser']) : ?>
                        <div class="alert alert-block alert-error fade in">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <?php echo Yii::app()->session['temporaryUser']; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Removing session variable so that associated message does not get displayed -->
                    <?php Yii::app()->session->remove('temporaryUser'); ?>

                    <?php echo $form->labelEx($model, 'username'); ?>

                    <div class="input-login-id-row">
                        <?php echo $form->textField(
                            $model,
                            'username',
                            ['class' => 'input-control']
                        ); ?>
                        <?php echo $form->error($model, 'username'); ?>
                    </div>

                    <?php echo $form->labelEx($model, 'password'); ?>

                    <div class="input-login-id-row">
                        <?php echo $form->passwordField(
                            $model,
                            'password',
                            ['class' => 'password-inputfield input-control']
                        ); ?>
                    </div>

                    <?php echo $form->error($model, 'password'); ?>

                    <div class="rememberMe-checkbox">
                        <div class="form-checkbox rememberMe">
                            <?php echo $form->checkBox($model, 'rememberMe', ['class' => 'input-checkbox']); ?>
                            <?php echo $form->label($model, 'rememberMe', ['class' => 'label-checkbox']); ?>
                            <?php echo $form->error($model, 'rememberMe'); ?>
                        </div>
                    </div>

                    <div class="container-login-form-btn">
                        <?php echo CHtml::submitButton('Login', ['class' => 'login-form-btn']); ?>
                    </div>
                    <?php $this->endWidget(); ?>
                </div>
            </div>
        </div> <!-- container-login end -->
    </div> <!-- login-section end -->

    <script>
        $('#LoginForm_username').change(function() {
            if (this.value.toLowerCase().endsWith('@gea.com'))
                $('#info').html("Warning: Please check you username; common usernames do not end with @gea.com")
        });

        jQuery(function($) {
            jQuery('body').on('click', '#togglebutton', function() {
                var This = $('#login-form')[0];
                This.hidden = !This.hidden;
            }); 
        });
    </script>
</body>

</html>