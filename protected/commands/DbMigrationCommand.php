<?php

/* This class implements the commands that can be access through the console mode
 * from command line. 
 */

class DbMigrationCommand extends CConsoleCommand
{
    /**
     * Print Version information print the welcome message with version number on the screen 
     * If required min or max versions are given, these values are validated
     * @return true, if successful.
     */
    protected function printVersionInfo($minversion=null, $maxversion=null) {
        echo "ProGrid Command Line Tools, v".Yii::app()->params['versionString']."\n";
        // version checking
        $ok = true;
        if ($minversion && version_compare(Yii::app()->params['versionString'], $minversion, '<')) {
            echo "Min Version $minversion of ProGrid not fulfilled".PHP_EOL;
            $ok = false;
        }
        if ($maxversion && version_compare(Yii::app()->params['versionString'], $maxversion, '>')) {
            echo "Max Version $maxversion of ProGrid not fulfilled".PHP_EOL;
            $ok = false;
        }
        return $ok;
    }

    public function actionInventory($dryrun=true) {
        // test min and max version 
        $MIN_VERSION = "1.2.9";
        $MAX_VERSION = "1.3.2";
        if (!$this->printVersionInfo($MIN_VERSION)) {
            echo "Version checking failed".PHP_EOL;
            return;
        }

        // find all projects that as an entry for inventory savings
        $items = Projects::model()->findAll('inventory_target>0 OR inventory_actual>0');
        echo "Projects with inventory data: ".count($items).PHP_EOL;
        echo "IDs: ".implode(", ",array_column($items, 'id')).PHP_EOL;
        foreach ($items as $item) {
            echo "Inventory figures: $item->inventory_target $item->inventory_actual ";
            $pkpi = new ProjectsKpi;
            $pkpi->projects_id = $item->id;
            $pkpi->kpi = "Inventory";
            $pkpi->initial = "";
            $pkpi->target = $item->inventory_target;
            $pkpi->achieved = $item->inventory_actual;
            $pkpi->updated = $item->change_date;
            if (false == $dryrun) {
                if (!$pkpi->save()) {
                    echo "Saving Kpi Failed".PHP_EOL;
                }
            } else {
                if (!$pkpi->validate()) {
                    echo "Validation of Kpi failed".PHP_EOL;
                }

            }

            echo "New entry: ".json_encode($pkpi->attributes).PHP_EOL;
        }
        if ($dryrun)
            echo "Nothering changed in dryrun mode";
    }

    /**
     * replace outdate project type "Project" by "Productivity"
     * clean forbidden chars from desc_initial, desc_approach, desc_objectives and project title
     */
    public function actionProjectsType($dryrun=true) {
        // test min and max version 
        $MIN_VERSION = "1.2.9";
        $MAX_VERSION = "1.3.2";
        if (!$this->printVersionInfo($MIN_VERSION)) {
            echo "Version checking failed".PHP_EOL;
            return;
        }

        // find all projects that as an entry for inventory savings
        $items = Projects::model()->findAll('type="Project"');
        echo "Projects with type 'Project': ".count($items).PHP_EOL;
        echo "IDs: ".implode(", ",array_column($items, 'id')).PHP_EOL;
        foreach ($items as $item) {
            // rewrite the project type
            $item->type = "Productivity";

            // moreover, we enforce name cleaning on restrictited fields
            if (!$item->validate()) {
                $pattern = '/[^a-zA-ZäöüÄÖÜß0-9\:\`\'\'\’\;\~\,\-!@\.\$€%\&\*\(\)\+\=\<\>\/\'\"\”\„\s\r\n]/';
                $length = strlen($item->name);
                $item->name = preg_replace($pattern, "", $item->name);
                echo "ID: $item->id. Removed ".($length - strlen($item->name))." chars from title";

                $length = strlen($item->desc_initial);
                $item->desc_initial = preg_replace($pattern, "", $item->desc_initial);
                echo "ID: $item->id. Removed ".($length - strlen($item->desc_initial))." chars from desc_inital";
                
                $length = strlen($item->desc_approach);
                $item->desc_approach = preg_replace($pattern, "", $item->desc_approach);
                echo "ID: $item->id. Removed ".($length - strlen($item->desc_approach))." chars from desc_approach";
                
                $length = strlen($item->desc_objectives);
                $item->desc_objectives = preg_replace($pattern, "", $item->desc_objectives);
                echo "ID: $item->id. Removed ".($length - strlen($item->desc_objectives))." chars from desc_objectives";
                echo PHP_EOL;
            }

            if (false == $dryrun) {
                if (!$item->save()) {
                    echo "Saving Project Failed".PHP_EOL;
                }
            } else {
                if (!$item->validate()) {
                    echo "Validation of Project failed for id:$item->id".PHP_EOL;
                }

            }
        }
        if ($dryrun)
            echo "Nothering changed in dryrun mode";
    }

    public function actionMachineIIoT($dryrun=true) {
        // test min and max version 
        $MIN_VERSION = "1.2.9";
        $MAX_VERSION = "2.3.8";
        if (!$this->printVersionInfo($MIN_VERSION)) {
            echo "Version checking failed".PHP_EOL;
            return;
        }

        // find all machine tags and group them by machine
        $machines = MachinesTags::model()->findAll(['select' => 'machines_id', 'distinct' => true]);
        echo "Found tags for #:".count($machines)." distinct machines\n";
        $ids = array_column($machines, 'machines_id');
        foreach ($ids as $machine_id) {
            echo "Working on id = $machine_id : ";
            // load all items for a given machine id
            $tags = MachinesTags::model()->findAllByAttributes(['machines_id' => $machine_id]);
            echo count($tags)." tags found ";

            $machinesIiot = new MachinesIiot;
            // set default values
            $machinesIiot->machines_id = $machine_id;
            $machinesIiot->iiotIp = "N/A";
            $machinesIiot->iiotMAC = "00:00:00:00:00:00";
            $machinesIiot->department = "";
            $machinesIiot->building = "";
            $machinesIiot->iiotVirtualDevice = 0;
            $machinesIiot->iiotIsConnected = 1;
            $machinesIiot->iiotIsAvailable = 1;
            $machinesIiot->iiotIsIpReserved = 0;
            $machinesIiot->iiotVlan = "N/A";
            $machinesIiot->iiotConnectivityType = "840D";
            $machinesIiot->iiotTopic = "MDA";

            foreach ($tags as $tag) {
                // try to map it onto the existing attributes
                $attribute = $tag->key;
                // echo "$attribute ";
                $machinesIiot->$attribute = $tag->value;
            }

            // map loaded values into the fields
            if (false == $dryrun) {
                if (!$machinesIiot->save()) {
                    echo "Saving IIoT Record Failed".PHP_EOL;
                }
            } else {
                if (!$machinesIiot->validate()) {
                    echo "Validation of IIoT Record failed".PHP_EOL;
                }
            }
            echo "New entry: ".json_encode($machinesIiot->attributes).PHP_EOL;

        }
        if ($dryrun)
            echo "Nothering changed in dryrun mode";
    }

    public function actionTags2Usecases() {
        // test min and max version 
        $MIN_VERSION = "2.3.9";
        $MAX_VERSION = "2.4.1";
        if (!$this->printVersionInfo($MIN_VERSION)) {
            echo "Version checking failed".PHP_EOL;
            return;
        }
        // find all machine tags and group them by machine
        $tags = ProjectsTags::model()->findAll();
        echo "Found tags for #:".count($tags)." distinct machines\n";
        foreach ($tags as $tag) {
            // find matching usecase
            $uc = Usecases::model()->findByAttributes(['name' => $tag->tag]);
            if ($uc) {
                // echo "Found tag $tag->tag";

                $puc = new ProjectsUsecases;
                $puc->projects_id = $tag->projects_id;
                $puc->usecases_id = $uc->usecases_id;
                if ($puc->save()) {
                    // optionally, we delete the entries from the tags table
                    try {
                        $transaction = Yii::app()->db->beginTransaction();
                        $tag->delete();
                        $transaction->commit();
                        Yii::log('Delete project tag with id ' . $tag->id, 'info', 'activity.Project');
                    } catch (Exception $e) {
                        $transaction->rollBack();
                        Yii::log('Delete project tag failed with error: ' . $e->getMessage(), 'error', 'activity.Project');
                    }
                } else {
                    echo "Cound not save object for project-$puc->projects_id with usecases-$puc->usecases_id\n";
                }
            } else
                echo "No Usecase for Tag $tag->tag\n";
        }
    }

    public function actionRemoveOtSecProjects($dryrun=true) {
        // test min and max version 
        $MIN_VERSION = "2.5.4";
        if (!$this->printVersionInfo($MIN_VERSION)) {
            echo "Version checking failed".PHP_EOL;
            return;
        }
        Yii::log("Start deleting all project entries of type 8 (otsec) and all related tags, usecases, milestones, and kpi", "info");

        $projects = Projects::model()->findAllByAttributes(['projects_types_id' => 8]);
        echo "Number of Projects of type 8 (OTsec): ".count($projects).PHP_EOL;
        foreach ($projects as $item) {
            echo "$item->id: $item->name ".
                count($item->tags)." | ".
                count($item->usecases).
                "\n";
            if (!$dryrun) {
                echo "Deleting this entry...";
                try {
                    Projects::model()->safeDelete($item->id);
                    $transaction = Yii::app()->db->beginTransaction();
                    $item->delete();
                    $transaction->commit();
                    Yii::log('Delete project with id ' . $item->id, 'info', 'activity.Project');
                } catch (Exception $e) {
                    $transaction->rollBack();
                    echo "Delete failed - we rolled back\n";
                    Yii::log('Delete project failed with error: ' . $e->getMessage(), 'error', 'activity.Project');
                }                
                echo "done\n";
            }
        }
    }
}
?>