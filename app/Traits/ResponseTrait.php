<?php

namespace App\Traits;

use Illuminate\Support\Facades\Schema;

trait ResponseTrait
{
    protected $message = '';
    protected $resource = 'Resource';

    public function setMessage($mesage)
    {
        $this->message = $mesage;
    }

    protected function continueResponse()
    {
        $response = [
            'status' => 'continue'
        ];
        return response()->json($response, 100);
    }


    protected function acceptedResponse()
    {
        $response = [
            'status' => 'accepted'
        ];
        return response()->json($response, 202);
    }

    protected function createdResponse($data = NULL)
    {
        $response = [
            'method' => request()->method(),
            'status' => 'success',
            'data' => $data,
            'message' => $this->message ?: 'Success'
        ];
        return response()->json($response, 201);
    }

    protected function showResponse($data = NULL)
    {
        return response()->json($data, 200);
    }

    protected function listResponse($data = NULL)
    {
        return response()->json($data, 200);
    }

    protected function updatedResponse($data = NULL)
    {
        $response = [
            'method' => request()->method(),
            'status' => 'updated',
            'data' => $data,
            'message' => $this->message ?: 'Success'
        ];
        return response()->json($response, 200);
    }

    protected function noContentResponse($message = '')
    {
        $this->message = $message ?? $this->message;
        $response = [
            'method' => request()->method(),
            'status' => 'error',
            'message' => $this->message ?: 'No Content'
        ];
        return response()->json($response, 201);
    }

    protected function resetContentResponse($message = '')
    {
        $this->message = $message ?? $this->message;
        $response = [
            'method' => request()->method(),
            'status' => 'error',
            'message' => $this->message ?: 'Reset Content'
        ];
        return response()->json($response, 205);
    }

    protected function partialContentResponse($message = '')
    {
        $this->message = $message ?? $this->message;
        $response = [
            'method' => request()->method(),
            'status' => 'error',
            'message' => $this->message ?: 'Partial Content'
        ];
        return response()->json($response, 206);
    }

    protected function deletedResponse($id)
    {
        $this->message = $message ?? $this->message;
        $response = [
            'status' => 'success',
            'method' => request()->method(),
            'data' => $id,
            'message' => $this->message ?: 'Success'
        ];
        return response()->json($response, 201);
    }

    protected function exceptionResponse($exception = NULL, $code = null)
    {
        if ($exception) {
            $data = [];
            $statusCode = $code ?? $exception->getCode();
            $response = [
                'status' => 'error',
                'code' => $statusCode == 0 ? 422 : $statusCode,
                'method' => request()->method(),
                'message' => $exception->getMessage(),
                'data' => $data
            ];
            return response()->json($response, 422);
        }
    }

    protected function validationErrorResponse($data = NULL)
    {
        $response = [
            'code' => 422,
            'status' => 'error',
            "message" => "The given data was invalid.",
            "errors" => $data
        ];
        return response()->json($response, $response['code']);
    }

    protected function unAuthorizeResponse()
    {
        $response = [
            'code' => 401,
            'status' => 'error',
            'message' => $this->message ?: 'WARNING! You are not an authorized user, disconnect now. Any attempts to gain unauthorized access will be prosecuted to the fullest extent of the law.'
        ];
        return response()->json($response, $response['code']);
    }

    protected function customErrorResponse($message, $code)
    {
        $response = [
            'code' => $code,
            'status' => 'error',
            "message" => $message,
        ];
        return response()->json($response, $code);
    }


    protected function successResponse($data): array
    {
        return [
            'status' => 'ok',
            'method' => $this->request->method(),
            'data' => $data,
        ];
    }

    protected function errorResponse(string $message, int $code = 404): array
    {
        return [
            'status' => 'error',
            'message' => $message,
            'code' => $code,
            'data' => [],
        ];
    }


    protected function resolveResourceClass($paginated): string
    {
        $items = $paginated->items();
        if (empty($items)) {
            throw new \Exception('No items found to resolve resource class.');
        }

        $modelClass = get_class(reset($items));
        $resourceClass = "App\\Http\\Resources\\" . class_basename($modelClass) . "Resource";

        if (!class_exists($resourceClass)) {
            throw new \Exception("Resource class {$resourceClass} not found.");
        }

        return $resourceClass;
    }

    protected function formatPaginated($paginated): array
    {
        try {
            $resourceClass = $this->resolveResourceClass($paginated);

            $data = $resourceClass::collection($paginated->items());

            return [
                'status' => 'ok',
                'method' => request()->method(),
                'data' => $data,
                'meta' => [
                    'current_page' => $paginated->currentPage(),
                    'per_page' => $paginated->perPage(),
                    'total' => $paginated->total(),
                    'last_page' => $paginated->lastPage(),
                ],
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
                'data' => [],
            ];
        }
    }

    protected function fetch(string $modelClass, ?\Closure $queryCallback = null, array $with = []): array
    {
        $query = $modelClass::query()->with($with);

        $modelInstance = new $modelClass;
        $table = $modelInstance->getTable();
        switch ($table) {
            case 'projects':
                $status = request('status');
                $query->when($status, fn($q) => $q->where('status', $status));
                break;

            case 'testimonials':
                $query->where('status', 'approved');
                break;

            case 'blogs':
                $category = $this->request->query('category');
                if ($category) {
                    $query->whereHas('category', function ($query) use ($category) {
                        $query->where('uuid', $category);
                    });
                }
                break;

            default:
                if (Schema::hasColumn($table, 'status')) {
                    $casts = $modelInstance->getCasts();

                    if (($casts['status'] ?? null) === 'boolean') {
                        $query->where('status', true);
                    }
                }
                break;
        }

        $search = request('search', null);
        if (Schema::hasColumn($modelInstance->getTable(), 'name')) {
            $query->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
        }

        if ($queryCallback) {
            $queryCallback($query);
        }

        $paginated = $query->latest()->paginate($this->limit, ['*'], 'page', $this->page);

        return $this->formatPaginated($paginated);
    }

    protected function fetchBySlug(string $modelClass, string $slug, string $resourceClass): array
    {
        $model = $modelClass::whereSlug($slug)->first();

        if (!$model) {
            return $this->errorResponse(class_basename($modelClass) . ' not found');
        }

        return $this->successResponse(new $resourceClass($model));
    }
    protected function fetchSingle(string $modelClass, string $resourceClass): array
    {
        $model = $modelClass::first();

        if (!$model) {
            return $this->errorResponse(class_basename($modelClass) . ' not found');
        }

        return $this->successResponse(new $resourceClass($model));
    }
}
