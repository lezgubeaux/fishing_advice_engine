<?php

class JsonReader {
    private $dataDir;

    /**
     * @param string $dataDir Path to the directory containing JSON files
     */
    public function __construct($dataDir = __DIR__ . '/../data/') {
        $this->dataDir = realpath($dataDir) . DIRECTORY_SEPARATOR;
    }

    /**
     * Loads and decodes a JSON file.
     * 
     * @param string $filename The name of the file (without .json extension)
     * @return array
     * @throws Exception if file is missing or JSON is invalid
     */
    public function load($filename) {
        $path = $this->dataDir . $filename . '.json';
        
        if (!file_exists($path)) {
            throw new Exception("Data file not found: " . $path);
        }

        $content = file_get_contents($path);
        $data = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Error decoding JSON from file: " . $path);
        }

        return $data;
    }
}
