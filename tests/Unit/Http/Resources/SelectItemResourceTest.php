<?php

namespace Tests\Unit\Http\Resources;

use Tests\TestCase;
use App\Http\Resources\SelectItemResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SelectItemResourceTest extends TestCase
{
    public function test_resource_builds_key_name_and_info_with_multiple_name_fields(): void
    {
        $robot = new SelectItemResourceRobotModel();
        $robot->setAttribute('id', 10);
        $robot->setAttribute('code', 'R-01');
        $robot->setAttribute('name', 'Robot A');
        $robot->setAttribute('type', 'demo');

        $request = new Request([
            'key' => 'id',
            'name' => ['code', 'name'],
            'info' => ['type'],
        ]);

        $data = (new SelectItemResource($robot))->toArray($request);

        $this->assertSame(10, $data['key']);
        $this->assertSame('R-01 Robot A', $data['name']);

        // When multiple name fields are used, remaining fields are put into info.
        $this->assertArrayHasKey('name', $data['info']);
        $this->assertSame('Robot A', $data['info']['name']);

        // Extra info fields
        $this->assertSame('demo', $data['info']['type']);
    }

    public function test_resource_supports_dotted_relation_info(): void
    {
        $company = new SelectItemResourceCompanyModel();
        $company->setAttribute('id', 5);
        $company->setAttribute('name', 'ACME');

        $robot = new SelectItemResourceRobotModel();
        $robot->setAttribute('id', 11);
        $robot->setAttribute('name', 'Robot B');
        $robot->setRelation('company', $company);

        $request = new Request([
            'key' => 'id',
            'name' => ['name'],
            'info' => ['company.name'],
        ]);

        $data = (new SelectItemResource($robot))->toArray($request);

        $this->assertSame(11, $data['key']);
        $this->assertSame('Robot B', $data['name']);
        $this->assertSame(['company' => ['name' => 'ACME']], $data['info']);
    }
}

class SelectItemResourceRobotModel extends Model
{
    protected $fillable = ['code', 'name', 'type'];

    public $timestamps = false;

    public function company()
    {
        return $this->belongsTo(SelectItemResourceCompanyModel::class);
    }
}

class SelectItemResourceCompanyModel extends Model
{
    protected $fillable = ['name'];

    public $timestamps = false;
}
