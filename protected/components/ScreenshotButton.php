<?php

Yii::import('zii.widgets.CPortlet');

/**
 * Class ScreenshotButton 
 * Class used for screenshot button widget
 */
class ScreenshotButton extends CPortlet
{
    // Button labels
    const CHART_BUTTON_LABEL = 'Capture Chart';
    const PAGE_BUTTON_LABEL = 'Capture Page';

    // Button css partial id
    const PARTIAL_BUTTON_ID = 'screenshot_';

    // Variables which are sent to the widget view
    const VIEW_VAR_BUTTON_ID = 'buttonId';
    const VIEW_VAR_DISPLAY_PROMPT = 'displayPrompt';
    const VIEW_VAR_CAPTURE_PAGE = 'capturePage';
    const VIEW_VAR_BUTTON_LABEL = 'buttonLabel';
    const VIEW_VAR_CAPTURE_ATTRIBUTE = 'captureAttribute';

    // Widget view name
    const WIDGET_VIEW_NAME = 'screenshotButton';

    /**
     * Css id selector for button that triggers javascript script
     *
     * @var string
     */
    public string $buttonId = '';

    /**
     * If the prompt for the widget should be displayed or not
     *
     * @var boolean
     */
    public bool $displayPrompt = false;

    /**
     * If we want to capture the whole page, rather than just the canvas object
     *
     * @var boolean
     */
    public bool $capturePage = false;

    /**
     * If we want to capture the customized class or id attributes, rather than just the container or canvas object
     *
     * @var string
     */
    public string $captureAttribute = '';


    /**
     * Method used to set a partial name for the button to make it 
     * easily identifiable in javascript
     *
     * @return string
     */
    protected function setPartialButtonId(): string
    {
        return self::PARTIAL_BUTTON_ID . $this->buttonId;
    }

    /**
     * If we want to capture the whole page, it makes sense 
     * to rename the button from "Capture Chart" to "Capture Page"
     *
     * @return string
     */
    protected function setButtonLabel(): string
    {
        $label = self::CHART_BUTTON_LABEL;

        if ($this->capturePage) {
            $label = self::PAGE_BUTTON_LABEL;
        }

        return $label;
    }

    /**
     * Method used to render the content for the copy button widget
     *
     * @return void
     */
    public function renderContent()
    {
        $this->render(self::WIDGET_VIEW_NAME, [
            self::VIEW_VAR_BUTTON_ID => $this->setPartialButtonId(),
            self::VIEW_VAR_DISPLAY_PROMPT => $this->displayPrompt,
            self::VIEW_VAR_CAPTURE_PAGE => $this->capturePage,
            self::VIEW_VAR_BUTTON_LABEL => $this->setButtonLabel(),
            self::VIEW_VAR_CAPTURE_ATTRIBUTE => $this->captureAttribute,
        ]);
    }
}
