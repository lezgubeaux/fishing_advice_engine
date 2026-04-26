<?php

class AdviceEngine {
    private $ecm;
    private $species;
    private $definitions;

    public function __construct($ecm, $species, $definitions) {
        $this->ecm = $ecm;
        $this->species = $species;
        $this->definitions = $definitions;
    }

    /**
     * Main entry point for generating advice
     */
    public function generateAdvice($inputs) {
        $preyInference = $this->inferPreyPositioning($inputs);
        
        // This is where we will eventually combine prey info with species biology
        // For now, let's focus on the ECM environmental logic
        return [
            'prey_logic' => $preyInference,
            'environmental_summary' => $this->summarizeEnvironment($inputs),
            'timestamp' => date('H:i:s')
        ];
    }

    /**
     * Logic based on ecm.json inference_rules
     */
    private function inferPreyPositioning($inputs) {
        $rules = $this->ecm['inference_rules']['prey_positioning'] ?? [];
        $matches = [];

        foreach ($rules as $rule) {
            $isMatch = true;
            foreach ($rule['conditions'] as $key => $expectedValue) {
                $actualValue = $inputs[$key] ?? null;
                
                // Simple equality check for now
                if ($actualValue != $expectedValue) {
                    $isMatch = false;
                    break;
                }
            }

            if ($isMatch) {
                $matches[] = $rule['infer'];
            }
        }

        // Return the best match or defaults
        if (!empty($matches)) {
            // Take the one with highest confidence for now
            usort($matches, fn($a, $b) => $b['confidence'] <=> $a['confidence']);
            return $matches[0];
        }

        return [
            'concentration' => 'unknown',
            'vertical_zone' => 'mid',
            'horizontal_zone' => 'near',
            'confidence' => 0.1,
            'note' => 'No specific environmental rules matched. Using general seasonal defaults.'
        ];
    }

    private function summarizeEnvironment($inputs) {
        $summary = "Inputs received: ";
        $parts = [];
        foreach ($inputs as $k => $v) {
            if (is_array($v)) $v = implode(', ', $v);
            $parts[] = ucfirst(str_replace('_', ' ', $k)) . ": <strong>$v</strong>";
        }
        return implode(' | ', $parts);
    }
}
