<?php

namespace App\Exceptions;

use Exception;

class UpdateCompteException extends Exception
{
    public function render()
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => 'UPDATE_COMPTE_ERROR',
                'message' => $this->getMessage(),
                'details' => null
            ]
        ], 500);
    }
}