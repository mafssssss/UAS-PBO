<?php
namespace Exceptions;

use Exception;

class DataNotFoundException extends Exception {
    public function __construct($message = "Data tidak ditemukan", $code = 404) {
        parent::__construct($message, $code);
    }
}
