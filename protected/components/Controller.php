<?php
/**
 * Controller is the customized base controller class.
 * All controller classes for this application should extend from this base class.
 */
class Controller extends CController
{
	/**
	 * @var string the default layout for the controller view. Defaults to '//layouts/column1',
	 * meaning using a single column layout. See 'protected/views/layouts/column1.php'.
	 */
	public $layout = '//layouts/column1';
	/**
	 * @var array context menu items. This property will be assigned to {@link CMenu::items}.
	 */
	public $menu = [];
	/**
	 * @var array the breadcrumbs of the current page. The value of this property will
	 * be assigned to {@link CBreadcrumbs::links}. Please refer to {@link CBreadcrumbs::links}
	 * for more details on how to specify this property.
	 */
	public $breadcrumbs = [];

	/**
	 * @var array
	 * An array of messages that are passed to the render view. If the array contains messages, they will
	 * be rendern on the top of the page (currently in template column1 and column2 but not in fullscreen) 
	 * with a dismiss button. If the array is left empty, no additional
	 * content is added to the page. Messages are alternatives to errors for forms. Due to the workflow in
	 * yii, messages can be set both in controller actions and views, as the final page is baked after 
	 * fully processing the view. 
	 * */
	public $messages = [];

	/* App $text to the list of messages. We introduce categories here althrough the implementation does
	 * not handle them yet. 
	 */
	public function addMessage(string $text, string $category="warning") {
		$this->messages[] = $text;
	}

	// one can configure this function be be called in Controller::filters() by adding an entry 'Layout'
	public function filterLayout(CFilterCHain $filterChain) {
		if (isset($_GET['layout']) && $_GET['layout'] == 'fullscreen')
			$this->layout = '//layouts/fullscreen';
		if (isset($_GET['layout']) && $_GET['layout'] == 'widescreen')
			$this->layout = '//layouts/column1';
		// run the remaining actions of the filters
		$filterChain->run();
	}
}