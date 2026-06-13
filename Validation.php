<?php
class Validation {
    private $errors = [];
    
    public function validate($data, $rules) {
        $this->errors = [];
        
        foreach ($rules as $field => $ruleSet) {
            $rules = explode('|', $ruleSet);
            $value = $data[$field] ?? '';
            
            foreach ($rules as $rule) {
                if ($rule == 'required' && empty($value)) {
                    $this->errors[$field] = ucfirst($field) . " is required";
                }
                
                if (strpos($rule, 'min:') === 0) {
                    $min = explode(':', $rule)[1];
                    if (strlen($value) < $min) {
                        $this->errors[$field] = ucfirst($field) . " must be at least {$min} characters";
                    }
                }
                
                if ($rule == 'email' && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field] = "Invalid email format";
                }
                
                if ($rule == 'date' && !empty($value) && !strtotime($value)) {
                    $this->errors[$field] = "Invalid date format";
                }
            }
        }
        
        return empty($this->errors);
    }
    
    public function getErrors() {
        return $this->errors;
    }
}
?>