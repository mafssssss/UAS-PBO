<?php
namespace Exceptions;

use Exception;

class ValidationException extends Exception {
    private $errors = [];

    public function __construct($message = "Validasi gagal", $errors = [], $code = 400) {
        parent::__construct($message, $code);
        $this->errors = $errors;
    }

    public function getErrors() {
        return $this->errors;
    }
}
