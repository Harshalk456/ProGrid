    <?php $this->renderPartial('application.views.layouts.header')?>
    <body class="home_container">
        <div class="container" id="page">
                <!-- header -->
            <div id="mainmenu">
                <?php 
                // $ysb = new YtkStoryboard();
                // if ($ysb->isStoryboard())
                //     $ysb->renderMenu();
                // else
                    $this->widget('bootstrap.widgets.TbNavbar', array(
                    'brand' => '<img src="./images/ProGrid_logo.png" alt="ProGrid" class="img-responsive header_logo">',
                    'collapse' => true,
                    'items' => array(array(
                        'class' => 'bootstrap.widgets.TbMenu',
                        'items' => array(
                            array('label' => 'Projects', 'items' => array(
                                array('label' => 'Overview', 'url' => array('/projects'), 'visible' => !Yii::app()->user->isGuest),
                                array('label' => 'My Projects', 'url' => array('/projects/myindex'), 'visible' => !Yii::app()->user->isGuest),
                                array('label' => 'Create Project', 'url' => array('/projects/create'), 'visible' => !Yii::app()->user->isGuest),
                                array('label' => 'Projects Overview', 'url' => array('/plants/savings')),
                                array('label' => 'Projects Status', 'url' => array('/projects/analyze')),
                                array('label' => 'DoI Approval', 'url' => array('/projects/approvalAdmin'), 'visible' => UserIdentity::hasRole(['leanmanager', 'leancoordinator'])),
                                // array('label' => 'OT Security Rollout', 'url' => array('/projects/OTrollout')),
                                // array('label' => 'COGS Manufacturing Program', 'url' => array('/projects/CogsProgram')),
                            ), 'visible' => !Yii::app()->user->isGuest),
                            array('label' => 'Tech-Matrix', 'url' => array('/products'), 'visible' => !Yii::app()->user->isGuest),
                            array('label' => 'Plants', 'items' => array(
                                array('label' => 'Overview', 'url' => array('/plants/index')),
                                array('label' => 'Site Charter', 'url' => array('/plants/sitecharter', 'id' => 7)),
                                array('label' => 'Site Assessment', 'url' => array('/plants/sitecharter2', 'id' => 7), 'visible' => UserIdentity::hasRole(['productionhead','globalcontroller'])),
                                array('label' => 'Lean Dashboard', 'url' => array('/plants/lean'), 'plant' => 7),
                                array('label' => 'GEA Worldmap', 'url' => array('/site/page', 'view' => 'worldmap')),
                                array('label' => 'Plant Contacts', 'url' => array('/PlantsContacts'), 'visible' => UserIdentity::hasRole('leancoordinator')),
                            ), 'visible' => !Yii::app()->user->isGuest),
                            array('label' => 'Machines', 'url' => array('/machines'), 'visible' => !Yii::app()->user->isGuest),
                            array('label' => 'Savings', 'items' => array(
                                array('label' => 'Savings Dashboard', 'url' => array('/plants/savingsLx')),
                                array('label' => 'Old Global Savings', 'url' => array('/plants/savingsL1'), 'visible' => UserIdentity::hasRole('admin')),
                                array('label' => 'Savings Development', 'url' => array('/plants/savingsDevelopment')),
                                array('label' => 'Savings by Projects', 'url' => array('/plants/savingscost')),
                                // array('label' => 'Savings by Type', 'url' => array('/plants/savingsByType'), 'visible' => UserIdentity::hasRole(['admin', 'leancoordinator'])),
                                array('label' => 'SC Savings', 'url' => array('/plants/scSavings'), 'visible' => UserIdentity::hasRole(['admin', 'digicoordinator'])),
                                array('label' => 'TMO Prep Tool', 'url' => array('/plants/tmoPrep'), 'visible' => UserIdentity::hasRole(['admin', 'leancoordinator'])),
                                array('label' => 'Target Setting', 'items' => [

                                    array('label' => 'Productivity Target Setting', 'url' => array('/plants/updateSavingTargets'), 'visible' => UserIdentity::hasRole(['admin','performancemanager'])),
                                    array('label' => 'Productivity Achievement Setting', 'url' => array('/plants/updateSavingAchievement'), 'visible' => UserIdentity::hasRole(['admin','performancemanager'])),
                                    array('label' => 'Factory of the Future Target Setting', 'url' => array('/plants/updateFofTargets'), 'visible' => UserIdentity::hasRole(['admin','performancemanager'])),
                                    array('label' => 'COGS Target Setting', 'url' => array('/plantkpi/CogsTargets'), 'visible' => UserIdentity::hasRole(['admin'])),
                                    array('label' => 'Cost Target Setting', 'url' => array('/plants/updateCostTargets'), 'visible' => UserIdentity::hasRole('admin')),
                                ], 'visible' => UserIdentity::hasRole(['admin', 'performancemanager'])),
                                array('label' => 'TOP/FLOP', 'url' => array('/plants/savingsComparison'), 'visible' => UserIdentity::hasRole(['leancoordinator','productionhead','globalcontroller'])),
                            ), 'visible' => !Yii::app()->user->isGuest),
                            array('label' => 'KPI', 'items' => array(
                                array('label' => 'Overview', 'url' => array('/plants/kpimultitable')),
                                array('label' => 'Plant Table', 'url' => array('/plants/kpitable')),
                                array('label' => 'Ranking', 'url' => array('/plantkpi/chartRanking')),
                                array('label' => 'Versus', 'url' => array('/plantkpi/chartVersus')),
                                array('label' => 'Time Series', 'url' => array('/plantkpi/chartTimeseries')),
                                array('label' => 'Lean Audit', 'url' => array('/plants/lean')),
                                array('label' => 'Edit Lean Data', 'url' => array('/PlantKpi/LeanEdit', 'plants_id' => 1), 'visible' => UserIdentity::hasRole('leancoordinator') ),
                                array('label' => 'Edit Digi Data', 'url' => array('/PlantKpi/DigiEdit', 'plants_id' => 1), 'visible' => UserIdentity::hasRole(['leancoordinator','digicoordinator']) ),
                                array('label' => 'Manage KPI', 'url' => array('/Kpi/admin'), 'visible' => UserIdentity::hasRole(['superadmin'])),
                                array('label' => 'Manage Plant KPI', 'url' => array('/PlantKpi'), 'visible' => UserIdentity::hasRole(['superadmin'])),
                            ), 'visible' => !Yii::app()->user->isGuest),
                            array('label' => 'Digi', 'items' => array(
                                array('label' => 'Dashboard', 'url' => array('/usecases/usecasesDashboard')),
                                array('label' => 'Matrix', 'url' => array('/usecases/usecasesMatrix')),
                                array('label' => 'Project Matrix', 'url' => array('/usecases/projectMatrix')),
                                array('label' => 'Plant Dashboard', 'url' => array('/plants/usecasesDashboard'), 'visible' => UserIdentity::hasRole('digicoordinator')),
                                array('label' => 'Use Cases', 'url' => array('/Usecases')),
                                array('label' => 'Implementation', 'url' => array('/Implementations')),
                                array('label' => 'Dependencies', 'url' => array('/usecases/usecasesDependency'), 'visible' => UserIdentity::hasRole('digicoordinator')),
                                array('label' => 'Quick Assessment', 'url' => array('/plants/digi'), 'visible' => UserIdentity::hasRole('digicoordinator')),
                                array('label' => 'IT Landscape', 'url' => array('/site/page', 'view' => 'itlandscape')),
                            ), 'visible' => !Yii::app()->user->isGuest),
                            array('label' => 'IIoT', 'items' => array(
                                array('label' => 'Machines Tags', 'url' => array('/MachinesTags'), 'visible' => UserIdentity::hasRole('digicoordinator')),
                                array('label' => 'Machines IIoT', 'url' => array('/MachinesIIoT')),
                                array('label' => 'Machines IIoT Download', 'url' => array('/MachinesIIoT/download')),
                                array('label' => 'Download Tags', 'url' => array('/Machines/download'), 'visible' => UserIdentity::hasRole('digicoordinator')),
                                array('label' => 'User Policies', 'url' => array('/userpolicies'), 'visible' => UserIdentity::hasRole('digicoordinator')),
                            ), 'visible' => UserIdentity::hasRole(['digimanager','digicoordinator'])),
                            array('label' => 'Reporting', 'items' => array(
                                array('label' => 'CAPEX', 'url' => array('/capexProjects', 'view' => 'index')),
                                array('label' => 'GPR', 'url' => array('/Gpr', 'view' => 'index'), 'visible' => UserIdentity::hasRole('superadmin')),
                            ), 'visible' => UserIdentity::hasRole(['admin','superadmin'])),
                            array('label' => 'SU', 'items' => array(
                                array('label' => 'xdev', 'url' => array('/site/xdev', 'view' => 'xdev'), 'visible' => UserIdentity::hasRole('superadmin')),
                                array('label' => 'user', 'url' => array('/user/admin')),
                                array('label' => 'user settings', 'url' => array('/userSettings/admin')),
                                array('label' => 'obfuscate role', 'items' => array_map(function($key, $value) {
                                        return array('label' => $value, 'url' => array('/user/obfuscate', 'role' => $key));
                                    }, array_keys(UserIdentity::getRoles()), array_values(UserIdentity::getRoles()) ),
                                ),
                                array('label' => 'IT Tools', 'url' => array('/ItTools', 'plants_id' => 1)),
                                array('label' => 'Site Charter Data', 'url' => array('/PlantKpi/SiteEdit', 'plants_id' => 1)),
                                array('label' => 'Master Data Update', 'url' => array('/PlantKpi/SiteMDU', 'plants_id' => 1)),
                                array('label' => 'Advanced Site Charter Data', 'url' => array('/PlantKpi/SiteEdit2', 'plants_id' => 1)),
                                array('label' => 'Site Strategic Factor', 'url' => array('/PlantKpi/SiteSfEdit', 'plant_id' => 1)),
                                array('label' => 'KPI Matrix Editor', 'url' => array('/PlantKpi/MatrixEdit')),
                                array('label' => 'KPI Matrix Viewer', 'url' => array('/PlantKpi/kpiMatrix')),
                                array('label' => 'Enabler', 'url' => array('/Enablers'), 'visible' => UserIdentity::hasRole('digicoordinator')),
                                array('label' => 'Technologies', 'url' => array('/Digitechnologies'), 'visible' => UserIdentity::hasRole('superadmin')),
                                array('label' => 'Knowledgebase', 'url' => array('/Knowledgebase'), 'visible' => UserIdentity::hasRole('superadmin')),
                                array('label' => 'Digi Projects', 'url' => array('/site/page', 'view' => 'digiprojects'), 'visible' => UserIdentity::hasRole('admin')),
                            ), 'visible' => UserIdentity::hasRole('superadmin')),
                            array('label' => '', 'icon' => 'icon-user icon-white', 'items' => array(
                                array('label' => 'Help', 'url' => array('/site/page', 'view' => 'help')),
                                array('label' => 'About', 'url' => array('/site/cms', 'view' => 'about')),
                                array('label' => 'OpEx Project', 'url' => array('/site/cms', 'view' => 'pmmanual')),
                                array('label' => 'Features Manual', 'url' => array('/site/page', 'view' => 'featuresmanual')),
                                array('label' => 'Invite user', 'url' => array('/temporaryUsers/create'), 'visible' => UserIdentity::hasRole('plantmanager')),
                                array('label' => 'Storyboard', 'url' => array('/site/storyboard'), 'visible' => UserIdentity::hasRole('admin')),
                                array('label' => 'Stop Obfuscate', 'url' => array('/user/obfuscate'), 'visible' => UserIdentity::hasRole('obfuscate')),
                                array('label' => 'Refresh Roles', 'url' => array('/site/renewrole')),
                                array('label' => 'Logout (' . Yii::app()->user->name . ')', 'url' => array('/site/logout')),
                            ), 'visible' => !Yii::app()->user->isGuest),
                            array('label' => 'Login', 'url' => array('/site/login'), 'visible' => Yii::app()->user->isGuest),
                        )),
                    )));?>
            </div><!-- mainmenu -->
        </div> <!-- container page -->
        <div class="container">
            <?php /* $ysb->renderHeader(); */ ?>
            <?php if (isset($this->breadcrumbs)) {
                    $this->widget('bootstrap.widgets.TbBreadcrumbs', array(
                        'links' => $this->breadcrumbs,
                    ));
                }
            ?><!-- breadcrumbs -->

            <?php echo $content; ?>

            <div class="clear"></div>
        </div>
        <a id="scroll-top"  href="#"><i class="icon-arrow-up  icon-white"></i>To Top</a>
        <?php $this->renderPartial('application.views.layouts.footer'/*, ['ysb' => $ysb]*/)?>
        <script src="js/external/html2canvas.min.js"></script>
        <script src="js/scrollButton/backtoTopButton.js"></script>
        <script src="js/widgets/copyButton.js"></script>
        <script src="js/widgets/screenshotButton.js"></script>
        <script src="js/helpers/pasteFromExcelInForm.js"></script>
    </body>
</html>
