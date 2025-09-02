<?php

/**
 * LeanAuditCommand class
 * 
 * CLI automation Service to process Lean Audit Files xlsx files
 * and to enrich such data with informations from the ProGrid database
 */
class LeanAuditAnalysisCommand extends CConsoleCommand
{
    /**
     * Look up all files in $path (which must be a glob-type search pattern) and extract all
     * audit data from all files and all sheets respectively into a single table. 
     */
    public function actionLeanAuditSummary($path, $year=2022, $outfile="results.xlsx") {
        $filenames = glob($path);
        LeanAuditService::compileReport($filenames, $year, $outfile);
    }

    /** experimental function to search through subfolders */
    private function glob_recursive($pattern, $flags = 0)
    {
        $files = glob($pattern, $flags);
        
        foreach (glob(dirname($pattern).'/*', GLOB_ONLYDIR|GLOB_NOSORT) as $dir)
        {
            $files = array_merge($files, self::glob_recursive($dir.'/'.basename($pattern), $flags));
        }
        
        return $files;
    }

    /** experimental function to search through subfolders */
    public function actionAnalyzeAuditFiles($path) {
        foreach (self::glob_recursive($path) as $filename) {
            // tokenize the filename
            $filename = basename($filename);
            $token = explode("_", $filename);
            if (count($token) > 1)
            echo(json_encode($token)).PHP_EOL;
        }
    }
}
