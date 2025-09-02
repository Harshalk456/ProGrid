<?php

/**
 * A helper class that converts a ProGrid projects model into a text, e.g. to be used in an AI vector embedding
 * 
 * We want to improve the class in the following way
 * - general render interface for all models
 * - specific renderers per model; potentially with the ability to hand over a callback function for the renderer used
 * - default renderer that generation a kind of key-value list from the attributes of the model
 * - encapsulate data retrieval trough CActiveDataProvide and CDbCriteria to filter the database in terms of the 
 *   project "language"
 * - using pagination technique to prepare batches for the embedding algorithm
 * - creation of (standarized) meta data that shall be stored in the knowledge base
 * 
 */
class RenderService {
    public function renderProjects($model) {
        // do it
        // textify the model
        $result = "";
        // render project general data
        $result.= "$model->name".PHP_EOL;
        // render status in terms of planned or completed
        $result.= "Start: $model->start_date, End: $model->end_date, Progress $model->doi/5".PHP_EOL;
        $result.= "Plant: ".$model->plant->name.PHP_EOL;
        $result.= "Initial Situation\n$model->desc_initial".PHP_EOL;
        $result.= "Project Approch\n$model->desc_approach".PHP_EOL;
        $result.= "Project Objectives\n$model->desc_objectives".PHP_EOL;
        $result.= "Notes and Business Case\n$model->notes".PHP_EOL;
        // render tags and usecases
        foreach ($model->usecases as $uc)
            $result.= $uc->name." ";
        // render timeline
        // render project milestones
        foreach ($model->milestones as $ms)
            $result.= "Milestone $ms->milestone_no: $ms->deliverables Expeded for $ms->target\n";
        // render KPIs
        foreach ($model->kpi as $kpi)
            $result.= "$kpi->kpi: Initiatl Situation $kpi->initial, Target $kpi->target, achieved $kpi->achieved\n";
        return $result;
    }

    public function renderUsecases($model) {
        // do it
        $result = "";
        // render project general data
        $result.= "$model->name".PHP_EOL;
        $result.= "$model->description".PHP_EOL;
        $result.= "Business Value $model->business_value".PHP_EOL;
        $result.= "Business Efforts $model->business_effort".PHP_EOL;
        return $result;
    }

    public function renderGeneric($model) {
        $result = "";
        $result.= json_encode($model->attributes);
        return $result;
    }

    public function render(int $id, string $modelClass) : string {
        // get the model

        $model = $modelClass::model()->findByPk($id);

        if ($model == null)
            return "";

        $renderer = "render$modelClass";
        // call the right renderer
        return $this->$renderer($model);
    }
}

// the monolitic original version
// class ProjectRenderService {
//     public static function render($id=1) {
//         $model = Projects::model()->findByPk($id);
//         if ($model == null)
//             return "";

//         // textify the model
//         $result = "";
//         // render project general data
//         $result.= "$model->name".PHP_EOL;
//         // render status in terms of planned or completed
//         $result.= "Start: $model->start_date, End: $model->end_date, Progress $model->doi/5".PHP_EOL;
//         $result.= "Plant: ".$model->plant->name.PHP_EOL;
//         $result.= "Initial Situation\n$model->desc_initial".PHP_EOL;
//         $result.= "Project Approch\n$model->desc_approach".PHP_EOL;
//         $result.= "Project Objectives\n$model->desc_objectives".PHP_EOL;
//         $result.= "Notes and Business Case\n$model->notes".PHP_EOL;
//         // render tags and usecases
//         foreach ($model->usecases as $uc)
//             $result.= $uc->name." ";
//         // render timeline
//         // render project milestones 
//         // render KPIs
//         foreach ($model->kpi as $kpi)
//             $result.= "$kpi->kpi: Initiatl Situation $kpi->initial, Target $kpi->target, achieved $kpi->achieved\n";
//         return $result;
//     }
// }

?>