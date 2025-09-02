<?php

/**
 * This is a largely reduced CLI interface to the AI services. we try to avoid all kind of logic 
 * in the facade class and leave the computation and data handling to the AiService
 */
class AiCommand extends CConsoleCommand
{
    private function printVersionInfo() {
        echo "\e[0;32;40mProGrid Command Line Tools\e[0m, v".Yii::app()->params['versionString']."\n";
    }

    public function actionCreateKbProjects($limit = 50) {
        $ai = new AiService();
        $ai->createKbGeneric($limit, 'Projects');
    }

    public function actionCreateKbUsecases($limit = 50) {
        $ai = new AiService();
        $ai->createKbGeneric($limit, 'Usecases');
    }
 
    public function actionRender($id=1) {
        echo ProjectRenderService::render($id);
    }

    public function actionTestBatchLearn() {
		$ai = new AiService;
        $criteria = $ai->getKbMissingCriteria('projects');
		$items = Projects::model()->findAll($criteria);
		echo "<br>";
		print_r(count($items)); echo "<br>";
		// print_r(array_slice($items, 0, 1, true));
        $ai->createKbGenericArray('projects', $criteria);

    }

    /**
     * Remarks: We can compute multiple embeddings with one call; 
     * on 17.6.25 the limit of array elements was 2048 (max length of the array)
     * However, a second limitation is how many tokens are allowed per minute; 
     * more difficutlt to determine and limited by Azure Subscriptions quotas 
     * as well as settings of the respective delopment and the tier of the 
     * OpenAI service (currently S0)
     * 
     * A test on 17.6.25 successfully computed 128 embeddings in a single call with a computation time of 2.7 sec
     * Compared to the first version (batch size 1, computation time 0.5 sec), this is a huge speed-up from 0.5 sec 
     * to 0.021 sec per project
     */
    public function actionTest($batchSize = 256) {
      $start = hrtime(true);
      $projects = Projects::model()->findAll();
      $source = [];
      $cnt = 0;
      $length = 0;
      $renderSrv = new RenderService;
      foreach ($projects as $prj) {
        $cnt ++;
        $source[] = $renderSrv->render($prj->id, "Projects");
        $length += strlen($renderSrv->render($prj->id, "Projects"));
        if ($cnt == $batchSize)
          break;
      }
      $embedding = ProGridAi::embedArray($source);
      // print_r($embedding);

      echo "Length of input $length (approximately ".($length/3/1000)."k token in ".count($source)." batches\n";
      echo "Processing Time ".(number_format((hrtime(true) - $start)/1e9,3)). "sec \n";
    }

    public function actionSparseGraph($topX = 20, $filename = 'connection_graph.json', $model = 'projects' ) {
        $ai = new AiService();
        $ai->computeSparseGraph($topX, $filename, $model);
    }
}
?>