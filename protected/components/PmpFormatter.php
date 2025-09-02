<?php

/** This formatter class simply add some missing formatting capabilities 
 *  of Yiis standard formatter for ProGrid.
 *  Recall, that the default implementation of GridView and DetailView allows
 *  for a column format of 
 *      FILENAME[:TYPE[:TITLE]]
 *  where some standard formatting TYPE are defined in CFormatter and extended
 *  by this class.
 *  Formatter can be used also outside gridviews through 
 *      Yii::app()->format->TYPE($value)
 *  which redirets to a call to the function formatTYPE either from this class or 
 *  from its base class CFormatter. Example: Although a bit length, the current can 
 *  be formatted through Yii::app()->format->Cur(2);
 */
class PmpFormatter extends CFormatter
{
    // section with general purpose formatter for data formats not supported by Yii

    /**
     * Shows an array of plain strings as comma separated list
     */
    public function formatArray($value) {
        if (is_array($value))
            return implode(", ", $value);
        else
            return $value;
    }

    /** formatter for EUR currency (appends a EUR behind number) */
    public function formatEur($value) {
        return number_format($value,2)." EUR";
    }

    /** formatter for currency (but without a symbol) */
    public function formatCur($value) {
        return number_format($value,2);
    }

    /**
     * Format the value with yii's build-in Markdown formatting class
     */
    public function formatMD($value) {
        $markdown = new CMarkdown;
        return $markdown->transform($value);
    }

    /**
     * We expect $value to be an instance of CActiveRecord. If this model
     * has an attribute name (or where name is a substring), this attribute
     * is shown as label and a hyperlink is inserted to /modelclassname/view 
     * for the respective id
     */
    public function formatLinkview($value) {
        if (!$value instanceof CActiveRecord)
            return "Not a model";
        
        $class = get_class($value);
        $labels = array_keys($value->attributes);
        if (in_array("name", $labels)) {
            $label = "name";
        } else {
            foreach ($labels as $l)
            if (strpos($l, "name") >= 0) {
                $label = $l;
                break;
            }
            // if we cannot find a name like attribute, we use the first
            // attribute as label
            $label = $labels[1];
        }

        return CHtml::link($value->$label, ["/$class/view", 'id' => $value->primaryKey]);
    }

    /**
     * We expect $value to be a string with an URL
     * Format the url as link with label "external link" and icon
     * Display "no link" if the string is empty
     */
    public function formatLink($value) {
        if (is_string($value) && strlen($value) > 0)
            return CHtml::tag('a', ['href' => $value, 'target' => '_blank'], 'External Link').' <i class="icon-folder-open"></i>'; 
        else
            return "no link";
    }

    // section with special purpose formatter to format data types that are defined by ProGrid framework
}