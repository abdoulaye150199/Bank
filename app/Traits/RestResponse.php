<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Resources\CompteResource;

trait RestResponse
{

    protected function success($data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }


    protected function error(string $message = 'Error', $errors = null, int $code = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => $code,
                'message' => $message,
                'details' => $errors
            ]
        ], $code);
    }

    /**
     * Return a paginated response with HATEOAS links
     */
    protected function pagination(LengthAwarePaginator $paginator, string $message = 'Success'): JsonResponse
    {
        $queryParams = request()->query();
        unset($queryParams['page']); // Remove page from base query
        
        $currentUrl = url()->current();
        $baseUrl = $currentUrl . '?' . http_build_query($queryParams);
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $paginator->through(function ($item) {
                return new CompteResource($item);
            })->values()->all(),
            'pagination' => [
                'currentPage' => $paginator->currentPage(),
                'totalPages' => $paginator->lastPage(),
                'totalItems' => $paginator->total(),
                'itemsPerPage' => $paginator->perPage(),
                'hasNext' => $paginator->hasMorePages(),
                'hasPrevious' => $paginator->currentPage() > 1
            ],
            'links' => [
                'self' => $baseUrl . '&page=' . $paginator->currentPage(),
                'next' => $paginator->hasMorePages() ? $baseUrl . '&page=' . ($paginator->currentPage() + 1) : null,
                'first' => $baseUrl . '&page=1',
                'last' => $baseUrl . '&page=' . $paginator->lastPage()
            ],
            '_links' => [
                'first' => $paginator->url(1),
                'last' => $paginator->url($paginator->lastPage()),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
            ]
        ], 200);
    }
}