<?php

namespace Modules\Admin\Http\Controllers;

use Modules\Admin\Http\Resources\TaskSelectItemResource;
use Modules\Admin\Http\Requests\TaskSelectItemRequest;
use App\Http\Controllers\Traits\SelectItemControllerTrait;
use Modules\Admin\Http\Controllers\AdminController;

use App\Http\Controllers\Traits\EntryDataTrait;
use Modules\Admin\Http\Actions\TaskAction;
use Modules\Admin\Http\Queries\TaskQuery;
use Modules\Admin\Http\Requests\TaskCreateRequest;
use Modules\Admin\Http\Requests\TaskSearchRequest;

class TaskController extends AdminController
{
    use EntryDataTrait {
        create as protected traitCreate;
        update as protected traitUpdate;
        delete as protected traitDelete;
        search as protected traitSearch;
        getDetail as protected traitGetDetail;
    }

    use SelectItemControllerTrait {
        getListSelect as protected traitGetListSelect;
    }

    public function create(TaskAction $action, TaskCreateRequest $request, string $operation = 'create')
    {
        return $this->traitCreate($action, $request, $operation);
    }

    public function update(TaskAction $action, TaskCreateRequest $request, $id, string $operation = 'update')
    {
        return $this->traitUpdate($action, $request, $id, $operation);
    }

    public function delete(TaskAction $action, $id, string $operation = 'delete')
    {
        return $this->traitDelete($action, $id, $operation);
    }

    public function search(TaskSearchRequest $request)
    {
        $query = app()->makeWith(TaskQuery::class, ['request' => $request]);
        return $this->traitSearch($query);
    }

    public function getDetail(TaskQuery $query, $id)
    {
        return $this->traitGetDetail($query, $id);
    }


    // ...
    public function getListSelect(TaskSelectItemRequest $request)
    {
        return $this->traitGetListSelect($request);
    }

    protected function selectItemQueryClass(): string
    {
        return TaskQuery::class;
    }

    protected function selectItemResourceClass(): string
    {
        return TaskSelectItemResource::class;
    }

}
