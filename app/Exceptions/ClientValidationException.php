<?php

namespace App\Exceptions;

use Exception;

class ClientValidationException extends Exception
{
    protected $errors;

    public function __construct(array $errors, string $message = "Erreur de validation des données client.", int $code = 422)
    {
        $this->errors = $errors;
        parent::__construct($message, $code);
    }

    public function render($request)
    {
        return response()->json([
            'status' => 'error',
            'message' => $this->getMessage(),
            'errors' => $this->errors
        ], $this->getCode());
    }
}