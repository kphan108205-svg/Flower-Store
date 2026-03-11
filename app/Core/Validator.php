<?php
namespace App\Core;

final class Validator {
    private array $errors = [];
    private array $validatedData = [];

    public function validate(array $data, array $rules): bool {
        foreach ($rules as $field => $ruleString) {
            $value = $data[$field] ?? '';
            $cleanValue = trim((string)($value ?? ''));

            $this->validatedData[$field] = $cleanValue;

            $ruleArray = explode('|', $ruleString);
            foreach($ruleArray as $rule) {
                [$ruleName, $param] = str_contains($rule, ':') ? explode(':', $rule) : [$rule, ''];

                $this->applyRule($field, $cleanValue, $ruleName, $param, $this->validatedData);

                if (isset($this->errors[$field])) break;
            }
        }

        return empty($this->errors);
    }

    private function applyRule(string $field, $value, $ruleName, $param, $allData): void {
        switch ($ruleName) {
            case 'required':
                if ($value === '')
                    $this->addError($field, 'Vui lòng nhập đầy đủ thông tin!');
                break;

            case 'phone':
                if ($value !== '' && !preg_match('/^\d{10}$/', $value))
                    $this->addError($field, 'Số điện thoại phải có 10 chữ số!');
                break;

            case 'email': 
                if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL))
                    $this->addError($field, 'Email không đúng định dạng!');
                break;

            case 'min':
                if ($value !== '' && strlen($value) < (int)$param)
                    $this->addError($field, 'Yêu cầu tối thiểu ' . $param . ' ký tự!');
                break;

            case 'max':
                if ($value !== '' && strlen($value) > (int)$param)
                    $this->addError($field, 'Yêu cầu tối đa ' . $param . ' ký tự!');
                break;

            case 'numeric':
                if ($value !== '' && !is_numeric($value)) 
                    $this->addError($field, 'Giá trị yêu cầu là số!');
                break;
            
            case 'compare':
                if ($value !== '' && $allData[$param] <= $value)
                    $this->addError($field, 'Giá trị không hợp lệ!');
                break;
            
            case 'larger':
                if ($value !== '' && $value <= $param)
                    $this->addError($field, 'Giá trị phải lớn hơn ' . $param . '!');
                break;

            case 'matches':
                if ($value !== $allData[$param])
                    $this->addError($field, 'Mật khẩu nhập lại không khớp!');
                break;
        }
    }

    private function addError($field, $message): void {
        if (!isset($this->errors[$field]))
            $this->errors[$field] = $message;
    }

    public function getData(): array {
        return $this->validatedData;
    }

    public function getFirstError(): ?string {
        return !empty($this->errors) ? reset($this->errors) : '';
    }
}