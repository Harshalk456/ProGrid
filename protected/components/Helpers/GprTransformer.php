<?php

/**
 * GprTransformer is a collection of helper functions for loading, parsing, and transforming
 * GPR source data 
 */

class GprTransformer {
    /**
     * The function mostly works in creating the layer from the gprraw table; however, the raw tables does not allow to 
     * reconstruct the names of the layers
     */
    public function buildLayer() {
        $L2PlantMap = CHtml::listData(Plants::model()->findAll(), 'L2ID', 'id');
        $items = Gprraw::model()->findAll(['select' => 'layerid', 'distinct' => true]);
        foreach ($items as $item) {
            $item = Gprraw::model()->findByAttributes(['layerid' => $item->layerid]);    // replace (attribute wise empty entry) by the first instance of layerid
            // look up if this kpi is existing in the data
            $layer = Layer::model()->findByAttributes(['layer_id' => $item->layerid]);
            if ($layer) {
                echo "Found existing $item->layerid in Layer. Skipping\n";
                // existing
            } else {
                // create it
                $newlayer = new Layer;
                $newlayer->layer_id = $item->layerid;
                $newlayer->name = "Layer with id $item->layerid";
                $newlayer->level = $item->layer != "" ? $item->layer : "0";
                // assign the default values
                $newlayer->valid_from = '1900-01-01';
                $newlayer->valid_until = '2100-12-31';
                // we translate the length abbrevation into a single letter
                if ($item->dirindir == "Dir")
                    $newlayer->dirindir = "d";
                else if ($item->dirindir == "Ind")
                    $newlayer->dirindir = "i";
                else 
                    $newlayer->dirindir = 'n';

                // the plant's l2id is encoded in the first 3 (out of 6 digis) of the layer id
                $l2id = (int)($item->layerid/1000);
                $newlayer->plants_id = $L2PlantMap[$l2id] ?? 70;    // we assign the topmost GEA entity to unkown items as it cannot be blank
                if ($newlayer->save())
                    echo "Created Layer $newlayer->name with new id $newlayer->layer_id in database\n";
                else {
                    echo "Failed to create Layer $newlayer->name\n";
                    print_r($newlayer->getErrors());
                    return;
                }
            }

        }
        echo "\n";
    }

    public function buildLayerNames() {
        $layers = Layer::model()->findAll();
        foreach ($layers as $layer) {
            // lookup layer name if exisint
            $layerraw = Layerraw::model()->findByPk($layer->layer_id);
            if ($layerraw) {
                $layer->name = $layerraw->name;
                $layer->save();
            }
        }
    }

    public function buildKpi() {
        // $criteria = new CDbCriteria;
        // $criteria->limit = 80000;
        // $items = GprRaw::model()->findAll($criteria);
        $items = Gprraw::model()->findAll(['select' => 'kpi', 'distinct' => true]);
        echo count($items);
        foreach ($items as $item) {
            // look up if this kpi is existing in the data
            $kpi = GprKpi::model()->findByAttributes(['name' => $item->kpi]);
            if ($kpi) {
                echo "Found existing $item->kpi in GprKpi. Skipping\n";
                // existing
            } else {
                // create it
                $gprkpi = new GprKpi;
                $gprkpi->name = $item->kpi;
                $gprkpi->save();
                echo "Created Kpi $gprkpi->name with new id $gprkpi->gprkpi_id in database\n";
            }

        }
        echo "\n";
    }

    public function buildGpr($newerThan = '1900-01-01') {
        $FAST_FILL_MODE = true;

        $criteria = new CDbCriteria;
        $criteria->order = 'gprraw_id ASC';
        $criteria->addCondition("modified > '$newerThan'");
        $criteria->limit = 10000;       // page size

        // build lookup tables
        $layerid2layerpk = CHtml::listData(Layer::model()->findAll(), 'name', 'layer_id');
        $name2kpiid = CHtml::listData(Gprkpi::model()->findAll(), 'name', 'gprkpi_id');

        // loop through all items matching the change data in gprraw
        $item_cnt = Gprraw::model()->count($criteria);
        echo "Found totally $item_cnt raw entries to prcess\n";

        $rawgpr = Gprraw::model()->findAll($criteria);
        echo count($rawgpr); 
        $idx = 0; $page = 1;
        while (count($rawgpr) > 0) {
            $models = [];
            foreach ($rawgpr as $item) {
                $idx++;
                if ($idx % 100 == 0)
                    echo "\rItem $idx/$item_cnt on page $page";
                // translate to the desired formatting
                $record = [];
                $record['year'] = $item->year;
                $record['month'] = $item->month;
                if ($item->VType == 'budget')       // we need special treatment here as we do not want to store the attribute budget and full year in separate fileds but encode them into special "months"
                    $record['month'] += 100;
                $record['layer_id'] = $item->layerid; 
                $record['gprkpi_id'] = $name2kpiid[$item->kpi] ?? 0; // we intentionally assign an invalid id to make such items fails the validation step
                
                if ($FAST_FILL_MODE) {
                    $gpr = new Gpr;
                    $gpr->attributes = $record;                    
                } else {
                    // look up the entry in table Gpr
                    $gpr = Gpr::model()->findByAttributes($record);
                    // $gpr = NULL;
                    if (!$gpr) {
                        $gpr = new Gpr;
                        $gpr->attributes = $record;
                    }
                }
                // fill in the actual data
                $gpr->value = $item->value;
                $gpr->modified = $item->modified;

                if ($FAST_FILL_MODE)
                    $models[] = $gpr;
                else {
                    if (!$gpr->save()) {
                        echo "Failed to save new GPR entry.";
                        print_r($gpr->getErrors());
                        return;
                    }
                }
            }
            if ($FAST_FILL_MODE) {   // check for fast insert mode
                Gpr::batchInsert($models);
            } 
            // query next search block
            
            $last_id = end($rawgpr)->gprraw_id;
            $page++;
            $criteria->addCondition("gprraw_id > $last_id");
            $rawgpr = Gprraw::model()->findAll($criteria);
        }
    }
}
