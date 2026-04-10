<?php

namespace App\Traits;

trait ApiResponser
{
    protected function success($data = null, string $message = 'Success', int $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function error(string $message = 'Something went wrong', int $code = 400, $errors = null)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }

    protected function validationError($errors, string $message = 'Validation failed', int $code = 422)
    {
        return $this->error($message, $code, $errors);
    }

    protected function unauthorized(string $message = 'Unauthorized')
    {
        return $this->error($message, 401);
    }

    protected function notFound(string $message = 'Resource not found')
    {
        return $this->error($message, 404);
    }
}