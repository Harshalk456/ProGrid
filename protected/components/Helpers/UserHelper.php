<?php
/**
 * UserHelper Class
 * 
 * Helper class for User related functions
 */
class UserHelper
{
    /**
     * Get homeplants for the current user
     *
     * @return array
     */
    public static function getUserHomeplants(): array
    {
        $homeplantIds = [];
		$settings = [];

		if (!empty(Yii::app()->user->settings)) {
			$settings = json_decode(Yii::app()->user->settings, true);

			if (isset($settings['rbac'])) {
				if (array_key_exists('homeplant', $settings['rbac'])) {
					$homeplantIds =  $settings['rbac']['homeplant'];
				}
			}
        }
        
        return $homeplantIds;
    }

    /**
     * Create a mailto link for sending email to all
     * @param $recipients (string or array of strings) with the 
     * @param $subject and the email content
     * @param $body. The link is displayed with
     * @param $linkText. Additionally, one can set customzized 
     * @param $htmlOptions to decorate the generted link.
     * @return string containing the html tag for output.
     * 
     * Remark: The escaping capabilities are limited. Linebreaks \n are replaced by a suitable 
     * representation. Other special are ignore which might results in non-functional links
     */
    public static function mailto($recipients, $subject, $body, $linkText, $htmlOptions=[]) {
        if (is_array($recipients)) {
            $recipients = implode(";", $recipients);
        }
        $body = "$recipients?subject=$subject&body=$body";
        $encoded_body = "";
        for ($i=0; $i < strlen($body); $i++) {
            if ($body[$i] == "\n")  // escape newline 
                $encoded_body .= "%0D%0A";
            else
                $encoded_body .= $body[$i];
        }

        $htmlOptions['href'] = "mailto:$encoded_body";
        return CHtml::tag('a', $htmlOptions, $linkText);
    }

    public static function doiApprovalMail($recipients, $model, $linkText, $htmlOptions=[]) {
        $subject = "ProGrid: Approve Project Status for '".rawurlencode($model->name)."'";
        $body = // the email is now written in clear text without htmlencoded characters 
            "Dear Controller,\n\n".
            "According to the project database in ProGrid, you are responsible for approval of performance projects. ".
            "The degree-of-implementation of project ".rawurlencode($model->name)." in ProGrid was set to level $model->doi.\n".
            "You can access ProGrid under ".
            urlencode(Yii::app()->createAbsoluteUrl('projects/approval', array('id' => $model->id)))." \n\n".
            "Please check the project calculation and approve the project or contact the responsible lean mananger for discussion\n\n".
            "Best regards\n\n".
            ucwords(Yii::app()->user->name);
        return self::mailto($recipients, $subject, $body, $linkText, $htmlOptions);
    }

    /**
     * Create a button with a mailto link that allows to generate the send login credentials email
     * @param $data an CActiveRecord instance of the user class
     */
    public static function createInviteLink($data)  {
        return self::mailto($data->email, "ProGrid: New Account", 
            "Dear $data->longname,\n\n".
            "we created an account for ProGrid for you.\n\n".
            "You can access ProGrid under ".urlencode(Yii::app()->createAbsoluteUrl(''))." \n\n".
            "User: $data->username \n".
            "Password: $data->password \n\n".
            "Best regards\n\n".
            "Andreas Pott",
            'Invite');
    }
}
