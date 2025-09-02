<?php

use GuzzleHttp\Client;

/**
   * This is a simple wrapper class to make a request to the BetterBOT-typed genAI services in the GEA Cloud.
   * The current implementation is prelimiary but serves very well for PoC and PoV purpose. More configuration
   * and error handling is needed for productive service. 
   * The credentials are stored in ProGrid's global configuration management files
   * 
   * We use the library guzzle to make the low level calls of the REST API and encapsulate this 
   * deep in the class.
   * As a service to the user, required requests from the cloud based AI services are made through function.
   * These function encapsulate the right url of the service as well proper parameter passing through 
   * the json objects.
*/
class ProgridAi
{
    // configuration 
    const verbosity = 0;

    /**
     * Load the configuration of the AI service from cloud credential storage
     * Make sure all required data points are set
     */
    static private function getConfig() : array {
        // check if all required config data is acutally provided
        if (!isset(Yii::app()->params['azure']) &&
            !isset(Yii::app()->params['azure']['progridai']) &&
            !isset(Yii::app()->params['azure']['progridai']['GPT4V_KEY']) &&
            !isset(Yii::app()->params['azure']['progridai']['apiUrl_gpt4o']) &&
            !isset(Yii::app()->params['azure']['progridai']['apiUrl_embedding']))   
            throw new CHttpException(404, 'The requested service ProGridAI is not configured on this server');
        return Yii::app()->params['azure']['progridai'];
    }

    /** 
     * refactored version to send requests witht the Guzzle client rather than plan 
     * curl calls (as it was used in the original implementation)
     */
    static private function request(array $post, string $url) {
        $config = self::getConfig();

        $client = new Client();

        try {
            $response = $client->post($url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'api-key' => $config['GPT4V_KEY'],
                ],
                'json' => $post,
                'http_errors' => false, // Optional: prevents Exceptions on HTTP-error codes
                'debug' => self::verbosity === 3, // controls debug output
                'proxy' => [
                    'https' => $config['proxy'],
                ],
            ]);

            return $response->getBody()->getContents();
        } catch (\Exception $e) {
            // error reporting
            return json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * the core of the rest request as a block. For the time being, we use the ada2 text embedding 
     * to compute the vector embedding (aka the feature vector)
     * @param $raw_request is a string for which we compute the embedding
     * @return an array of floats of dimentsion 1536 (for the ada2 embedding)
     */
    static function embed(string $raw_request): array
    {
        $config = self::getConfig();

        // this is the format for our embedding to send a request to that model
        $data = [
            "input" => $raw_request,
            'encoding_format' => 'float',
        ];

        $response = self::request($data, $config['apiUrl_embedding']);

        // this is the code we need to extract the answer from the call to the embedding model
        $data = json_decode($response, true);
        $answer = $data['data'][0]['embedding'] ?? false;
        return $answer;
    }

    /** experimental version of embed that is capable of computing the embedding in array style
     * i.e. it receives an array of chunks and it requires an array of embeddings
     */
    static function embedArray(array $raw_request): array
    {
        $config = self::getConfig();

        // we skip empty arrays and return an empty vector for such calls
        if (count($raw_request) == 0)
            return [];

        // this is the format for our embedding to send a request to that model
        $data = [
            "input" => $raw_request,
            'encoding_format' => 'float',
        ];

        $response = self::request($data, $config['apiUrl_embedding']);
        // this is the code we need to extract the answer from the call to the embedding model
        $data = json_decode($response, true);
        $answer = [];
        if (!isset($data['data'])) {
            // TODO: improve error handling: one could receive an error json object like this
            // {"error":{"code":"429","message": "Requests to the Embeddings_Create Operation [...] have exceeded call rate limit [...]. Please retry after 40 seconds. ..."}}
            Yii::log("ProGridAi:embedArray: Error in AI Model Request".($response ?? "<no response received from API call>. raw request was ".json_encode($raw_request)), 'error');
            throw new CHttpException(404, 'embedArray: We did not receive the desired data from request to OpenAI Service');
        }
        foreach ($data['data'] as $line)
            $answer[] = $line['embedding'] ?? false;
        return $answer;
    }

    /** the core of the REST request to send a simple prompt to the engine
     */
    static function ask($raw_request): string
    {
        $config = self::getConfig();

        // diese sehr viel kürzere Version funktioniert auch mit gpt-4o
        $data = [
            "messages" => [[
                "role" => "system",
                "content" => $raw_request,
            ]],
        ];

        $response = self::request($data, $config['apiUrl_gpt4o']);

        $data = json_decode($response, true);
        $answer = $data['choices'][0]['message']['content'] ?? false;
        return $answer;
    }
}

?>