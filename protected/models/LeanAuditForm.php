<?php

/**
 * Data model to support upload of results from the lead audit through a Excel Table
 */
class LeanAuditForm extends CFormModel
{
	// attributes
	public $excelfile;
	public $plants_id;
	public $year;

	public function rules()
	{
		return array(
			array('excelfile', 'file', 'types' => 'xlsx', 'safe' => false),
			array('plants_id', 'numerical', 'integerOnly' => true),
			array('year', 'numerical', 'integerOnly' => true),
		);
	}
}