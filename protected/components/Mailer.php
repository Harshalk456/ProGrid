<?php

/**
 * General purpose helper functions for the project. Both for data and markup
 */

class Mailer {
    // read the configuration data for the flowmailer from a file
    private $config = []; 
    
    function __construct() { 
        $this->config = Yii::app()->params['azure']['flowmailer'];
    }

    public $errormsg = "";
    /** 
     * The function issues the actual call with plain curl; amongst others, it configures the proxy and 
     * set user credentials (namely a placeholder ":") to work with the GEA proxy configuration
     */
    private function apiRequest($url, $data, $contentType, $headers = [], $includeHttpCode = false, $proxy = '') {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);    // Disabling SSL verification (equivalent to `-k` in curl)

        if (!empty($proxy)) {
            curl_setopt($ch, CURLOPT_PROXY, $proxy);
            curl_setopt($ch, CURLOPT_PROXYTYPE,  CURLPROXY_HTTP);
            curl_setopt($ch, CURLOPT_PROXYAUTH,  CURLAUTH_NEGOTIATE);
            curl_setopt($ch, CURLOPT_PROXYUSERPWD, ':'); // Proxy negotiate authentication with current windows USER
        }
        if ($contentType === 'application/x-www-form-urlencoded') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        } else {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        }

        $defaultHeaders = ['Content-Type: '.$contentType];

        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($defaultHeaders, $headers));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);
        $decodedResponse = json_decode($response, true);

        if ($includeHttpCode) {
            $decodedResponse['http_code'] = $httpCode;
        }
        return $decodedResponse;
    }

    /**
     * Send a single email with the preconfigured email service (currently flowmailer) based on 
     * @param $email of the recipient
     * @param $subject the headline of the email to be send
     * @param $body is the actual string content of the email; if format is 'html' then, the 
     *        mode of the email will be set to HTML (it is by default pure text)
     * @param $format is 'plain' text by default and can be set to 'html'. All other string 
     *        but html will be treated as text in the current version
     * @return true if successful
     */
    public function send(string $email, string $subject, string $message, string $format = 'plain') {
    
        // Validate inputs
        if (filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($subject) && !empty($message)) {
    
            $tokenResponse = $this->apiRequest($this->config['tokenUrl'], [
                    'grant_type' => 'client_credentials',
                    'client_id' => $this->config['client_id'],
                    'client_secret' => $this->config['client_secret'],
                ], 'application/x-www-form-urlencoded', [],
                true,
                $this->config['proxy']);
    
            if (isset($tokenResponse['access_token'])) {
                $token = $tokenResponse['access_token'];
                // Step 2: Submit the message
                $payload = [
                    "data" => ["var2" => "value3"],
                    "headerFromAddress" => "no-reply-progrid@gp.gea.com",
                    "headerFromName" => "Progrid Info System",
                    "headerToName" => "Recipient",
                    "messageType" => "EMAIL",
                    "recipientAddress" => $email,
                    "senderAddress" => "no-reply-progrid@gp.gea.com",
                    "subject" => $subject,
                    // "text" => $message,
                    "html" => $message,
                ];
                if ($format == 'html') {
                    $payload['html'] = $message;
                } else  {   // all other cases including the default "plain" case
                    $payload['text'] = $message;
                }
    
                $messageResponse = $this->apiRequest($this->config['submitUrl'], json_encode($payload), 
                    'application/json', [
                    'Authorization: Bearer '.$token,
                    'Content-Type: application/json',
                ], true,  $this->config['proxy']);
    
                if ($messageResponse['http_code'] === 201) {
                    return true;
                } else {
                    $this->errormsg.= "Failed to send message.";
                    return false;
                }
            } else {
                $this->errormsg.= "Failed to retrieve token.";
                return false;
            }
        } 
        $this->errormsg.= "Invalid input. Please provide a valid email, subject, and message.";
        return false;
    }
}

?>
