<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BaseModelTest extends TestCase
{
    /**
     * Test that BaseModel uses HasFactory trait.
     */
    public function test_base_model_uses_has_factory(): void
    {
        $this->assertTrue(in_array(HasFactory::class, class_uses(BaseModel::class)));
    }

    /**
     * Test that BaseModel casts created_at and updated_at to datetime.
     */
    public function test_base_model_has_datetime_casts(): void
    {
        $model = new BaseModel();
        $casts = $model->getCasts();

        $this->assertArrayHasKey('created_at', $casts);
        $this->assertArrayHasKey('updated_at', $casts);
        $this->assertEquals('datetime', $casts['created_at']);
        $this->assertEquals('datetime', $casts['updated_at']);
    }

    /**
     * Test that BaseModel has fillable array defined.
     */
    public function test_base_model_has_fillable_array(): void
    {
        $model = new BaseModel();

        $this->assertIsArray($model->getFillable());
    }
}
