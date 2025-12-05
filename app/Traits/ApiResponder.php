<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponder
{
    /**
     * Format respons sukses.
     * @param mixed $data Data yang akan dikirim.
     * @param string $message Pesan respons.
     * @param int $status Kode status HTTP.
     * @return JsonResponse
     */
    protected function success(mixed $data, string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    /**
     * Format respons error.
     * @param string $message Pesan error.
     * @param int $status Kode status HTTP.
     * @param mixed $data Data tambahan (misalnya error validasi).
     * @return JsonResponse
     */
    protected function error(string $message = 'Error', int $status = 400, mixed $data = null): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'data' => $data, 
        ], $status);
    }
}