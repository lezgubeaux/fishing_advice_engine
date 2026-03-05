<?php

class JsonReader {
    private $dataDir;

    /**
     * @param string $dataDir Path to the directory containing JSON files
     */
    public function __construct($dataDir = __DIR__ . '/../data/') {
        $this->dataDir = realpath($dataDir) . DIRECTORY_SEPARATOR;
    }

    private $definitionsCache = null;

    /**
     * Loads and decodes a JSON file, resolving any dynamic references.
     * 
     * @param string $filename The name of the file (without .json extension)
     * @return array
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

        // Recursively resolve any "source": "definitions.xxx" links
        return $this->resolveReferences($data);
    }

    /**
     * Finds data placeholders and injects data from definitions.json
     */
    private function resolveReferences($data) {
        if (!is_array($data)) return $data;

        $resolvedData = [];
        foreach ($data as $key => $value) {
            // Priority 1: Direct Value Reference (e.g. "@definitions.seasons")
            if (is_string($value) && strpos($value, '@definitions.') === 0) {
                $defKey = str_replace('@definitions.', '', $value);
                $value = $this->getDefinition($defKey);
            } 
            // Priority 2: Recursion for nested structures
            elseif (is_array($value)) {
                $value = $this->resolveReferences($value);
                
                // Special case: "source" key inside an object
                if (isset($value['source']) && is_string($value['source']) && strpos($value['source'], 'definitions.') === 0) {
                    $defKey = str_replace('definitions.', '', $value['source']);
                    $value['options'] = $this->getDefinition($defKey);
                }
            }
            
            $resolvedData[$key] = $value;
        }
        return $resolvedData;
    }

    /**
     * Helper to load and cache definitions.json
     */
    private function getDefinition($key) {
        if ($this->definitionsCache === null) {
            $path = $this->dataDir . 'definitions.json';
            if (!file_exists($path)) return null;
            $this->definitionsCache = json_decode(file_get_contents($path), true);
        }

        // Our definitions.json has a root "definitions" key
        return $this->definitionsCache['definitions'][$key] ?? null;
    }
}
