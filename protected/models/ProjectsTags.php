<?php

/**
 * This is the model class for table "projects_tags".
 *
 * The followings are the available columns in table 'projects_tags':
 * @property integer $id
 * @property integer $projects_id
 * @property string $category
 * @property string $tag
 * @property timestamp $change_date
 */
class ProjectsTags extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'projects_tags';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('projects_id, category, tag, change_date', 'required'),
			array('projects_id', 'numerical', 'integerOnly' => true),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, projects_id, category, tag, change_date', 'safe', 'on' => 'search'),
			// a custom rule to test for uniqueness of multicolumns
			array('tag', 'checkUniqueness'),
			// custom rule to test for tag where only one of a set can be applied
			array('tag', 'mutuallyExclusive', Projects::getClassificationTags()),
		);
	}

	/**
	 *  Method used to check if a project's id/tag combination is unqiue
	 *
	 * @param $attribute
	 * @param $params
	 * 
	 * @return void
	 */
    public function checkUniqueness($attribute, $params)
    {
		// we do not accept doublicates (except for category )
		$model = self::model()->find('projects_id = ? AND tag = ? AND category = ? AND category != "doi_history"', array($this->projects_id, $this->tag, $this->category));
	
		if($model != null) {
			$this->addError('tag', "Tag already exists for this project");
		}
	}	
	
	/**
	 *  Special validation rule to enforce mutually exclusive (only on a set of tags) behavior
	 *  e.g. in can assign only one out of a list of allowed classification tags
	 *  Having mutually exclusive tags implcies uniqueness of the tag
	 */
	public function mutuallyExclusive($attribute, $params) {
		if (!$params)
			return;
		// before checking existing attribute, we look up of the attribute to be saved is in
		// the mutually exclusive list
		if (!in_array($this->$attribute, $params[0]))
			return;
		// check if for current projects we find more than one entry
		$matches = self::findAllByAttributes(['projects_id' => $this->projects_id, 'tag' => $params[0]]);
		$m = count($matches);
		// we found exactly one match and this record is not new
		if (count($matches) == 1 && $matches[0]->id == $this->id) 
			return;	// no problem, the match is our record
		
		// if we found a matches, this one is not exclusive
		if (count($matches) > 0) {
			$this->addError('tag', 'This tag must be mutually exclusive with an existing tag e.g. "'.$matches[0]->tag.'"');
		}
	}

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'projects_id' => 'Projects',
			'category' => 'Category',
			'change_date' => 'Change Date',
			'tag' => 'Tag',
		);
	}

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 *
	 * Typical usecase:
	 * - Initialize the model fields with values from filter form.
	 * - Execute this method to get CActiveDataProvider instance which will filter
	 * models according to data in model fields.
	 * - Pass data provider to CGridView, CListView or any similar widget.
	 *
	 * @return CActiveDataProvider the data provider that can return the models
	 * based on the search/filter conditions.
	 */
	public function search()
	{
		// @todo Please modify the following code to remove attributes that should not be searched.

		$criteria=new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('projects_id', $this->projects_id);
		$criteria->compare('category', $this->category);
		$criteria->compare('change_date', $this->change_date);
		$criteria->compare('tag', $this->tag, true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return ProjectsTags the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
     * Method used to validate certain fields before save
     *
     * @return void
     */
	public function beforeSave()
    {
		// auto update the change_date on save
		$this->change_date = date("Y-m-d H:i:s");
        return parent::beforeSave();
    }
}
