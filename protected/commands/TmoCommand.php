<?php

/* This class implements the commands that can be access through the console mode
 * from command line. Depending PHP runtime configuration, one can start the 
 * console mode from the projects root diretory with
 * 
 *      php.exe protected\yiic Dbservice Index --type=123
 * 
 * To call the function actionIndex and the parameter type=123
 * Simiar to controllers, we can create more instances of commands and actions
 * with proper naming scheme to add both commands, functions, and parameters to 
 * be called from the command line.
 */

use Shuchkin\SimpleXLSXGen;

class TmoCommand extends CConsoleCommand
{
    private function printVersionInfo() {
        // echo "ProGrid Command Line Tools, v".Yii::app()->params['versionString']."\n";
        echo "\e[0;32;40mProGrid Command Line Tools\e[0m, v".Yii::app()->params['versionString']."\n";
    }

    /**
     * Export tmo_monthly table directly from the database
     */
    public function actionMonthly($filename = "tmo_monthly.xlsx", $start_year = Pmp::lastYear)
    {
        $tmo = Projects::computeTmoForecast(Projects::model()->findAll(), $start_year, $start_year+3);
        usort($tmo, function($a, $b) { return $a['id'] <=> $b['id'];});
        
        $xlsx = SimpleXLSXGen::fromArray( $tmo );
                
        // offer the file as a download
        if (!$xlsx->saveAs($filename))
            echo "Error while saving $filename";
        return;        

    }

    /**
     * This fuction generates the reoccuring project list as delivered firstly on Nov/2023 to GEA TMO
     * The list contains all active projects of the Factory of the Future Program (type 2,3,4) listed by
     * division, plant, project title
     */
    public function actionFofTable($filename = "tmo_list_for_fof.xlsx") {
        $ex = new YtkExport();
        $ex->fileformat = 'xlsx';
        $ex->dataProvider = new CActiveDataProvider('Projects', [
            'criteria' => [
                'condition' => 'projects_types_id IN (2,3,4) AND doi!=0 AND active!=0',
                'order' => 'name ASC',
                ]
            // Sort by firstly name and secondly division where sorting by division is complicated because of LR tree
            // filter out projects with Doi 0, inactive factories, and inactive projects
        ]);
        $ex->columns = explode(",", "plant.divisionName:text:Division,plant.name:text:plant,name:text:Project Name,doi"); //division, plant, name";

        $items = $ex->transformArray();
            
        // create the object for file generation
        $xlsx = SimpleXLSXGen::fromArray( $items );
            
        // offer the file as a download
        if (!$xlsx->saveAs($filename))
            echo "Error while saving $filename";
    }
}
?>