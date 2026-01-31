<?php

namespace Modules\Admin\Http\Controllers;

use Modules\Admin\Http\Controllers\AdminController;

use App\Http\Controllers\Traits\SelectItemControllerTrait;
use App\Http\Controllers\Traits\EntryDataTrait;
use Modules\Admin\Http\Actions\RobotAction;
use Modules\Admin\Http\Queries\RobotQuery;
use Modules\Admin\Http\Requests\RobotCreateRequest;
use Modules\Admin\Http\Requests\RobotSearchRequest;
use Modules\Admin\Http\Requests\RobotSelectItemRequest;

class RobotController extends AdminController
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

    public function create(RobotAction $action, RobotCreateRequest $request, string $operation = 'create')
    {
        return $this->traitCreate($action, $request, $operation);
    }

    public function update(RobotAction $action, RobotCreateRequest $request, $id, string $operation = 'update')
    {
        return $this->traitUpdate($action, $request, $id, $operation);
    }

    public function delete(RobotAction $action, $id, string $operation = 'delete')
    {
        return $this->traitDelete($action, $id, $operation);
    }

    public function search(RobotSearchRequest $request)
    {
        $query = app()->makeWith(RobotQuery::class, ['request' => $request]);
        return $this->traitSearch($query);
    }

    public function getListSelect(RobotSelectItemRequest $request)
    {
        return $this->traitGetListSelect($request);
    }

    protected function selectItemQueryClass(): string
    {
        return RobotQuery::class;
    }

    public function getDetail(RobotQuery $query, $id)
    {
        return $this->traitGetDetail($query, $id);
    }


    // ...
}
