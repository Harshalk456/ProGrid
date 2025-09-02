<?php

/* The cronCommand class collects project automation tasks. It requires to operating system to trigger its
 * functions where the function names indicate the required frequency to call them (currently only a daily)
 * handler is implemented. 
 * The PHP project itself cannot schedule execution but if scheduled execution is started from outside, this
 * class hold the function to run ProGrid services.
 */

class CronCommand extends CConsoleCommand
{
    private function printVersionInfo() {
        // echo "ProGrid Command Line Tools, v".Yii::app()->params['versionString']."\n";
        echo "\e[0;32;40mProGrid Command Line Tools\e[0m, v".Yii::app()->params['versionString']."\n";
    }

    private function dailyTasks() {
        // execute all tasks that we want to have execute once a day
        Yii::log("Cron was here - this is what we can do - run something!", "info");
    }

    public function actionDaily() {
        $this->printVersionInfo();
        // log the call
        Yii::log("actionDaily: Started", 'info');

        // call daily handler
        try {
            $this->dailyTasks();
        }
        catch (e) {
            // log error
            Yii::log("actionDaily: Caught an error while executing daily routine", 'error');
        }
        // log conclusion of the task
        Yii::log("actionDaily: Completed", 'info');
    }

}
?>