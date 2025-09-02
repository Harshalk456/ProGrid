<?php

/**
 * Core wrapper of the AI knowledgebase. It handles the RAG like database and comparisons, fills 
 * the database with embedded vectors and has some build in queries to perform AI enabled searching
 */
class AiService {
    public $verbose = true;

    /** compute cosineSimilarity if the vectors are unit vectors; this routine 
     * shall reduce some 65% computation time compared to the normal version 
     * but it can only be applied, if vectorA and vectorB are already unit vectors */
    public function cosineSimilarityFast(array $vectorA, array $vectorB) {
        $dotProduct = 0.0;

        $length = count($vectorA);
        if ($length !== count($vectorB)) {
            throw new Exception("Die Vektoren müssen die gleiche Länge haben.");
        }

        for ($i = 0; $i < $length; $i++) {
            $dotProduct += $vectorA[$i] * $vectorB[$i];
        }

        return ($dotProduct);
    }

    public function cosineSimilarity(array $vectorA, array $vectorB) {
        $dotProduct = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        $length = count($vectorA);
        if ($length !== count($vectorB)) {
            throw new Exception("Die Vektoren müssen die gleiche Länge haben.");
        }

        for ($i = 0; $i < $length; $i++) {
            $dotProduct += $vectorA[$i] * $vectorB[$i];
            $normA += $vectorA[$i] * $vectorA[$i]; 
            $normB += $vectorB[$i] * $vectorB[$i]; 
        }

        $normA = sqrt($normA);
        $normB = sqrt($normB);

        if ($normA == 0 || $normB == 0) {
            throw new Exception("Ein oder beide Vektoren haben eine Null-Norm, wodurch Cosine Similarity undefiniert wird.");
        }

        return ($dotProduct / ($normA * $normB));
    }

    /** load the data from all projects into the knowledge base 
     *  This function has an update logic that compares the change data of 
     *  the project with the change data of the knowledgebase entry
     *  @param $limit process only the first x values
     *  @param $criteria apply a selection to the projects to process only some of them; 
     *         default to null which means "all proejcts in the database"
     * 
     *  @remark This implementation is deprecated will be removed in favor 
     *          of the generic kb generator
    */
    private function createKb($limit = 50, $criteria=null) {
        if ($criteria)
            $projects = Projects::model()->findAll($criteria);
        else
            $projects = Projects::model()->findAll();
        $models = [];
        foreach ($projects as $idx => $prj) {
            // try to load a respective entry (for update) rather than generating it
            $model = KnowledgeBase::model()->findByAttributes(['model' => 'projects', 'src_id' => $prj->id]); //, 'embedding_model' => 'ada2']);
            if ($model && strtotime($model->updated_at) > strtotime($prj->change_date)) {
                if ($this->verbose)
                    echo "Skipping $idx      \r";
                continue;
            }
            // generate chunk and embedding
            $renderSrv = new RenderService;
            $chunk = $renderSrv->render($prj->id, 'projects');
            $embedding = ProGridAi::embed($chunk);

            if (!$model) {
                $model = new KnowledgeBase;
                $model->model = 'projects';
                $model->src_id = $prj->id;
                $model->embedding_model = "ada2";
            }
            $model->updated_at = date("Y-m-d H:i:s");
            $model->embedding = $embedding;

            // save the model also in our database
            if (!$model->save()) {
                echo "Error while saving model for $model->src_id\n";
                echo json_encode($model->getErrors());
                echo "\n\n";
            }

            if ($this->verbose)
                echo "Processing $idx\r";
            if ($idx > $limit)
                break;
        }
        if ($this->verbose)
            echo "Number of processed projects in database: ".$idx.PHP_EOL;
    }

    /** create a db Criteria that filters a given table for those entries of the 
     *  Knoweldge, that need to be processed 
     *  The function is designed such that the CDbCriteria return from this function shall be used on 
     *  data models of CActiveRecord other than KnowledgeBase to extract those entries that do not have
     *  a connected Knowledgebase record. You can (and often should) add other search criteria to the 
     *  returned $criteria, either explicitly or implicitly by using it inside a widget with pagination 
     *  Another typical augmentation of the criteria is to add conditions on $modelClass. E.g.
     *      $criteria = getKbRenewalCriteria("Projects", "changeData");
     *      $criteria->compare('t.doi',5);
     *  Will delivery all projects with outdated knowledgebase entry AND a projects.doi=5
     * 
     *  @param $modelClass (string) the name of the model for which the comparision with Knowledgebase shall be created (e.g. projects) 
     *  @param $modelClassChangeData (string) the name of the attribute that expresses the time when it was updated and to which the timestamp
     *         of knowledgebase shall be compared. the attribute/column will be converted using SQL's UNIX_TIMESTAMP
     *  @return the CDbCriteria to be used e.g. in findAll() or CActiveDataProvider
     * */
    public function getKbRenewalCriteria(string $modelClass, $modelClassChangeDate = 'change_date') {
        $primaryKey = $modelClass::model()->tableSchema->primaryKey;
        $criteria = new CDbCriteria;
		$criteria->join = "LEFT JOIN knowledgebase as `kb` ON (kb.src_id=t.$primaryKey AND kb.model='$modelClass')";
		// $criteria->join = "LEFT JOIN knowledgebase as `kb` ON kb.src_id=t.$primaryKey";           
        // $criteria->compare('kb.model', $modelClass);
		$criteria->addCondition("UNIX_TIMESTAMP(kb.updated_at) < UNIX_TIMESTAMP(t.$modelClassChangeDate)");

        return $criteria;
    }

    /** create a db Criteria that filters a given table for those entries of the 
     *  Knoweldge, that need to be processed as they do not exisit in the knowledgebase */
    public function getKbMissingCriteria(string $modelClass) {
        $primaryKey = $modelClass::model()->tableSchema->primaryKey;
        $criteria = new CDbCriteria;
		$criteria->join = "LEFT JOIN knowledgebase as `kb` ON (kb.src_id=t.$primaryKey AND kb.model='$modelClass')";
        // $criteria->compare('kb.model', $modelClass);
		$criteria->addCondition("kb.knowledgebase_id IS NULL"); //IS NULL");

        return $criteria;
    }

    /** create a db Criteria that search for orphanted items in the knowledgeBase
     *  Do not confuse this function with the other getXCriteria as it returns a search 
     *  criterion to be applied on KnowledgeBase model (rather than on other models)
     *  Knoweldge, that need to be processed as they do not exisit in the knowledgebase */
    public function getKbOrphantCriteria(string $modelClass) {
        $primaryKey = $modelClass::model()->tableSchema->primaryKey;
        $tablename = $modelClass::model()->tableName();
        $criteria = new CDbCriteria;
		$criteria->join = "LEFT JOIN $tablename as `m` ON t.src_id=m.$primaryKey";           
        $criteria->compare('t.model', $modelClass);
		$criteria->addCondition("m.$primaryKey IS NULL");

        return $criteria;
    }

    /** Use this function to create a CDbCriteria object to filter the knowledgebase Table
     *  The generated criteria has build in LEFT joints for both projects and plants letting one
     *  filter the database with conditions on structured project and plant data.
     *  The two tables are embedded with the alias `projects` and `plant`. 
     *  One can add filter criteria on plants or projects to limited the serach in
     *  knowledge base by GEA plant hierarchy or by project types
     *  One can apply any criteria on the connected tables. Typical examples are
     *  
     *      $criteria = getKbProjectsCriteria;
     *      // use only completed projects from the knowledgebase (rather than all as by default)
     *      $criteria->compare('projects.doi', 5);      
     *      // search within the left-right range of a given division, here SFT (from 2 to 33)
     *      $criteria->addCondition('plants.lft>2 AND plants.rgt<33');
     *      
     * @return criteria (CDbCriteria)
     */
    public function getKbProjectsCriteria() {
        $modelClass = "projects";
        $primaryKey = $modelClass::model()->tableSchema->primaryKey;
        $tablename = $modelClass::model()->tableName();
        $criteria = new CDbCriteria;
		$criteria->join = 
            "LEFT JOIN projects as `projects` ON t.src_id=projects.$primaryKey ".
            "LEFT JOIN plants as `plant` ON projects.plant_id=plant.id ";           
        return $criteria;
    }

    /** we expect that the criteria on the model class is suitable of canceling out up to date entries in the database
     *  e.g. because we generated the criteria with self::getKbRenewalCriteria or self::getKbMissingCriteria
     * @REMARK it seems that the improved array version of createKb* is now fast than the typical quota from the openAI
     * service as it consumes more token that are available per minute.
     */
    public function createKbGenericArray($modelClass = 'projects', $criteria = null) : int {
        // we use a moderate chunk size; tests showed that processing with up to 128 elements is possible
        // for data size of "projects"-type. However, the speedup is eaten by the maximum requests of the Azure OpenAI
        // subscription (e.g. in S0 tier, we create in one more tokens than allowed)
        $chunkSize = 16;
        $criteria = $criteria ?? new CDbCriteria();

        $totalCount = $modelClass::model()->count($criteria);
        $pageCount = ceil($totalCount / $chunkSize);

        $pkName = $modelClass::model()->tableSchema->primaryKey; // get the primary key (this needs to be generalized)

        $service = new RenderService;
        $cnt = 0;
        // loop over pages; although we precompute the number of requred pages, in fact we use the pageCOunt only as upper
        // limit for the loop. This is because of the "living nature" of the database: After processing the first chunk
        // the repeated execution of the findAll($criteria) will work only on the at this time missing elements
        // we could also go for a while (count($item) > 0) loop but the a priori computed uppler limit will ensure
        // that the call ends in case that there is an underlying problem that cannot print open item to zero
        for ($page = 0; $page < $pageCount; $page++) {
            $criteria->limit = $chunkSize;

            $items = $modelClass::model()->findAll($criteria);

            // Intermediate result: items per page
            $pageItems = [];
            $chunks = [];
            foreach ($items as $item) {
                // which shall be better done in a new function of the render service
                $renderer = "render$modelClass";
                $toString = $service->$renderer($item);

                // we store the data items of the current page in pairs of (record, string) with a zero based indexing
                // such that the computed vector embeddings and source items can be paired in the processing part below
                $pageItems[] = [$item, $toString];
                $chunks[] = $toString;
            }

            // we can now handle all $chunkSize Items in one call
            $embedding = ProGridAi::embedArray($chunks);
            
            // walk through the current page again and update the knowledgebase items
            // as the pageItems are in a zero based array (same indexing as the computed vectors in $embedding)
            // we can used easily match model and vector pairs to be stored in the database
            foreach ($pageItems as $index => &$line) {
                // write the results to database
                $model = KnowledgeBase::model()->findByAttributes(['model' => $modelClass, 'src_id' => $line[0]->$pkName]); //, 'embedding_model' => 'ada2']);
                $pk = $line[0]->$pkName;

                // it there is no kb-item to update, create a new kb-item
                if (!$model) {
                    $model = new KnowledgeBase;
                    $model->model = $modelClass;
                    $model->src_id = $pk;
                    $model->embedding_model = "ada2";
                }
                $model->updated_at = date("Y-m-d H:i:s");
                $model->embedding = $embedding[$index];

                // save the model also in our database
                if (!$model->save()) {
                    echo "Error while saving model $modelClass for $model->src_id\n";
                    echo json_encode($model->getErrors());
                    echo "\n\n";
                }
            }
            $cnt += count($pageItems);

            echo "Iteration $page: Completed ".count($pageItems)." at page size $chunkSize given totel $cnt from $totalCount                    \r";
        }
        echo "\n";
        return $cnt;
    }

    /** load the data from a given CActiveRecord model class into the knowledge base 
     *  The function is preconfigured to model 'projects' but can be used for other 
     *  models that are supported by RenderService as well.
     * 
     *  This function has an build-in update logic that compares the change data of 
     *  the project with the change data of the knowledgebase entry
     *  @param $limit process only the first x values
     *  @param $modelClass
     *  @param $modelClassChangeData a data column of model class that indicates 
     *  @param $criteria apply a selection to the projects to process only some of them; 
     *         default to null which means "all proejcts in the database"
     *  @return the number of processes (generated) entries in the knowledgebase 
    */
    public function createKbGeneric($limit = 50, $modelClass = 'projects', $modelClassChangeDate = 'change_date', $criteria = null) : int {
        if ($criteria)
            $projects = $modelClass::model()->findAll($criteria);
        else
            $projects = $modelClass::model()->findAll();

        $models = [];
        $service = new RenderService;
        $cnt = 0;
        foreach ($projects as $idx => $prj) {
            $pkName = $prj->tableSchema->primaryKey; // get the primary key (this needs to be generalized)
            $pk = $prj->$pkName;
            // try to load a respective entry (for update) rather than generating it
            $model = KnowledgeBase::model()->findByAttributes(['model' => $modelClass, 'src_id' => $pk]); //, 'embedding_model' => 'ada2']);
            
            if ($model && isset($prj->$modelClassChangeDate) && strtotime($model->updated_at) > strtotime($prj->$modelClassChangeDate)) {
                if ($this->verbose)
                    echo "Skipping $idx      \r";
                continue;
            }

            // generate chunk and embedding
            $chunk = $service->render($pk, $modelClass);
            $embedding = ProGridAi::embed($chunk);

            if (!$model) {
                $model = new KnowledgeBase;
                $model->model = $modelClass;
                $model->src_id = $pk;
                $model->embedding_model = "ada2";
            }
            $model->updated_at = date("Y-m-d H:i:s");
            $model->embedding = $embedding;

            // save the model also in our database
            if (!$model->save()) {
                echo "Error while saving model $modelClass for $model->src_id\n";
                echo json_encode($model->getErrors());
                echo "\n\n";
            }

            if ($this->verbose)
                echo "Processing $idx\r";

            // limit the number of items to process per call to limit
            $cnt++;
            if ($cnt > $limit)
                break;
        }
        echo "Number of processed $modelClass in database: ".$idx.PHP_EOL;
        return $cnt;
    }

    /** getRanking uses the knowledge base 
     * @param ref (array) is an embedding vector of same type as the one used in the knowedgebase
     * for that type of selected model 
     * @param modeClass the type of connecte model entries (mainly projects or usecases in early versions)
     * that are used for the search.
     * @param criteria (CDbCriteria) can be used as option to limit the items in the database
     * that are searched for the ranking. 
     * The returned items from the knowledgebase are sorted in descending order for cosineSimilarity
     * metrics 
     * @return array|null is structured as key-value pairs where the key is the src_id and the value is the 
     * cosineSimilarity to the reference vector $ref. null is returned for improper data 
     */
    public function getRanking(array $ref, $modelClass = 'projects', CDbCriteria $criteria = null) {
        $criteria = $criteria ?? new CDbCriteria;
        $criteria->compare('model', $modelClass);
        $ranking = [];
        $data = KnowledgeBase::model()->findAll($criteria);
        foreach ($data as $idx => $model) {
            $similarity = ($this->cosineSimilarity($model->embedding, $ref));
            $ranking[$model->src_id] = $similarity;
        }
        arsort($ranking);
        return $ranking;
    }

    public function getKbItem($id, $model = 'projects') {
        $model = KnowledgeBase::model()->findByAttributes([
            'src_id' => $id,
            'model' => $model,
        ]);
        return $model;
    }

    /** compute a spare graph representation of the relation between all projects. 
     *  Therefore, we do the following
     * @param $topX determine the number of items to save in the graph for each entry. 
     *        It thereby defines how "sparse" the graph is.
     * @param $filename defines the (json) textfile to which the graph is saved. The file 
     *        format is a plain nested array: The outer index maps src_ids to inner arrays, 
     *        where the inner arrays are plain number lists with $topX items each with the 
     *        ranking of the closest (connected) items in the knowledge base
     * @param $model is a string selecting the database model of the knowledgebase items,
     *        e.g. projects or usecases
     */
    public function computeSparseGraph($topX, $filename, $model) {

        $kb = KnowledgeBase::model()->findAllByAttributes(['model' => $model]);
        $kb_count = count($kb);
        echo "We found: $kb_count items in the knowledge base that we need to look into\n";

        $kb_graph = [];
        // loop through all projects in the knowledge base
        foreach ($kb as $idx => $item) {
            echo "Processing $idx / $kb_count       \r";
            // compute the topX ranking for each item
            $ranking = [];
            foreach ($kb as $model) {
                $similarity = ($this->cosineSimilarityFast($model->embedding, $item->embedding));
                $ranking[$model->src_id] = $similarity;
            }
            arsort($ranking);
            $kb_graph[$item->src_id] = array_keys(array_slice($ranking, 1, $topX, true));
        }
        // finally sort the graph for the keys
        ksort($kb_graph);
        echo "\n\n";
        file_put_contents($filename, json_encode($kb_graph, JSON_PRETTY_PRINT));
    }
}

?>