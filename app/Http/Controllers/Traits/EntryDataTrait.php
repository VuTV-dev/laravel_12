<?php

namespace App\Http\Controllers\Traits;

use Illuminate\Http\Request;
use App\Http\Actions\BaseAction;
use App\Http\Queries\BaseQuery;

trait EntryDataTrait
{
    /* -------------------------------------------------
     | CRUD Methods
     | -------------------------------------------------
     */

    /**
     * Create a new resource.
     *
     * @param BaseAction $action
     * @param Request $request
     * @param string $operation
     * @return \Illuminate\Http\JsonResponse
     */
    public function create(BaseAction $action, Request $request, string $operation = 'create')
    {
        try {
            $data = array_merge($request->validated(), ['operation' => $operation]);
            $result = $action->execute($data);

            return $this->success($result, 'Created successfully', 201);
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    /**
     * Update an existing resource.
     *
     * @param BaseAction $action
     * @param Request $request
     * @param int|string $id
     * @param string $operation
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(BaseAction $action, Request $request, $id, string $operation = 'update')
    {
        try {
            $data = array_merge($request->validated(), ['id' => $id, 'operation' => $operation]);
            $result = $action->execute($data);

            return $this->success($result, 'Updated successfully');
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    /**
     * Delete a resource.
     *
     * @param BaseAction $action
     * @param int|string $id
     * @param string $operation
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(BaseAction $action, $id, string $operation = 'delete')
    {
        try {
            $action->execute(['id' => $id, 'operation' => $operation]);

            return $this->success(null, 'Deleted successfully');
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    /**
     * Get detail of a resource.
     *
     * @param BaseQuery $query
     * @param int|string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDetail(BaseQuery $query, $id)
    {
        try {
            $data = $query->findById($id);

            if (!$data) {
                return $this->error('Resource not found', 404);
            }

            return $this->success($data, 'Retrieved successfully');
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    /**
     * Search/List resources with pagination.
     *
     * @param BaseQuery $query
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(BaseQuery $query)
    {
        try {
            $data = $query->paginate();

            return $this->success($data, 'Retrieved successfully');
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    /* -------------------------------------------------
     | Query Execution Methods
     | -------------------------------------------------
     */

    /**
     * Execute an action with request data and return response.
     *
     * @param BaseAction $action
     * @param Request $request
     * @param string $message
     * @param int $code
     * @return \Illuminate\Http\JsonResponse
     */
    protected function executeAction(
        BaseAction $action,
        Request $request,
        string $message = 'Success',
        int $code = 200
    ) {
        $result = $action->execute($request->validated());

        return $this->success($result, $message, $code);
    }

    /**
     * Execute a query and return paginated response.
     *
     * @param BaseQuery $query
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function executeQuery(
        BaseQuery $query,
        string $message = 'Success'
    ) {
        $data = $query->paginate();

        return $this->success($data, $message);
    }

    /**
     * Execute a query and return collection response.
     *
     * @param BaseQuery $query
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function executeQueryAll(
        BaseQuery $query,
        string $message = 'Success'
    ) {
        $data = $query->all();

        return $this->success($data, $message);
    }

    /**
     * Execute a query and return single item response.
     *
     * @param BaseQuery $query
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function executeQuerySingle(
        BaseQuery $query,
        string $message = 'Success'
    ) {
        $data = $query->first();

        if (!$data) {
            return $this->error('Resource not found', 404);
        }

        return $this->success($data, $message);
    }

    /**
     * Execute a query with select items.
     *
     * @param BaseQuery $query
     * @param array $columns
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function executeQuerySelect(
        BaseQuery $query,
        array $columns = ['id', 'name'],
        string $message = 'Success'
    ) {
        $data = $query->selectItems($columns);

        return $this->success($data, $message);
    }
}

