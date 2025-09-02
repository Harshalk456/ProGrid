<?php

Yii::import('zii.widgets.CPortlet');

/**
 * Class CopyButton 
 * Class used for copy button widget
 */
class CopyButton extends CPortlet
{
    /**
     * Css Class for button that triggers javascript script
     *
     * @var string
     */
    public string $buttonClass = '';

    /**
     * If the prompt for the widget should be displayed or not
     *
     * @var boolean
     */
    public bool $displayPrompt = false;

    /**
     * Method used to set a partial name for the button to make it 
     * easily identifiable in javascript
     *
     * @return string
     */
    public function setPartialButtonClass(): string
    {
        return 'copyExcel_' . $this->buttonClass;
    }

    /**
     * Method used to tender the content for the copy button widget
     *
     * @return void
     */
    protected function renderContent()
	{
        $this->render('copyButton', [
            'buttonClass' => $this->setPartialButtonClass(),
            'displayPrompt' => $this->displayPrompt,
        ]);
	}
}
