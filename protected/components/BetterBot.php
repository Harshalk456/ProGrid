<?php

class BetterBot {
    /**
     * This is a simple wrapper class to make a request to the BetterBOT genAI services in the GEA Cloud.
     * The current implementation is prelimiary but serves very well for PoC and PoV purpose. More configuration
     * and error handling is needed for productive service. 
     * The credentials are stored in ProGrid's global configuration management 
     */
    const max_output_token = 3000;  // original value 800; longer output such as 1500 is possible but it seems to largely increate computation time; 

    // the core of the rest request as a block
    static function ask($raw_request, $max_token = null) : string {
        // get the credentials from Yii global Params
        if (!isset(Yii::app()->params['azure']['betterbot']))
            throw new CHttpException(404, 'The requested service BetterBOT is not configured on this server');
        $config = Yii::app()->params['azure']['betterbot'];

        $max_token = $max_token ?? self::max_output_token;

        $apiUrl = $config['apiUrl'];
        $GPT4V_KEY = $config['GPT4V_KEY'];

        $headers = [
            "Content-Type: application/json",
            "api-key: $GPT4V_KEY",
        ];

        $data = [
            "messages" => [
              [
                "role" => "system",
                "content" => [
                  [
                    "type" => "text",
                    "text" => $raw_request,
                  ]
                ]
              ]
            ],
            "temperature" => 0.7,
            "top_p" => 0.95,
            "max_tokens" => $max_token,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        curl_setopt($ch, CURLOPT_URL, $apiUrl);

        // curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_VERBOSE, 3);
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        $answer = $data['choices'][0]['message']['content'] ?? false;
        return $answer;
    }

}

// ALMOST Equivalent Code for an Ajax Call with jQuery: (as provided by Copilot)
// $.ajax({
//   url: "https://api.example.com/data",
//   type: "POST",
//   data: JSON.stringify({ "key": "value" }),
//   contentType: "application/json",
//   headers: {
//       "Authorization": "Bearer YOUR_ACCESS_TOKEN"
//   },
//   success: function(response) {
//       console.log(response);
//   },
//   error: function(xhr, status, error) {
//       console.error("Error: " + error);
//   }
// });
