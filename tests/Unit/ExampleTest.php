<?php

namespace Tests\Unit;

use App\Http\Requests\RoleRequest;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_get_all_roles_returns_a_collection(): void
    {
        $mock = Mockery::mock('alias:\App\Models\Role');
        $mock->shouldReceive('all')
        ->once()
        ->andReturn(new Collection([
            new Role(['name' => 'admin', 'display_name' => 'Admin']),
            new Role(['name' => 'hokim', 'display_name' => 'Hokim']),
        ]));

        $service = new RoleService();
        $roles = $service->getRoles();

        $this->assertInstanceOf(Collection::class, $roles);
        $this->assertCount(2, $roles);
    }

    public function test_get_role_by_id_returns_a_role(): void
    {
        $role = new Role;
        $role->id = 1;
        $role->name = 'admin';
        $role->display_name = 'Admin';

        $mock = Mockery::mock('alias:'.Role::class);
        $mock->shouldReceive('find')
            ->once()
            ->with(1)
            ->andReturn($role);

        $service = new RoleService();
        $foundRole = $service->getRoleById(1);

        $this->assertInstanceOf(Role::class, $foundRole);
        $this->assertEquals(1, $foundRole->id);
    }

    public function test_create_role_create_a_new_role(): void
    {
        $requestData = ["name" => 'admin', "display_name" => "Admin"];
        $mockRequest = Mockery::mock(RoleRequest::class);
        $mockRequest->shouldReceive('validated')
            ->once()
            ->andReturn($requestData);

        $createRole = new Role;
        $createRole->name = $requestData['name'];
        $createRole->display_name = $requestData['display_name'];
        $createRole->id = 1;

        $mock = Mockery::mock('alias:'.Role::class);
        $mock->shouldReceive('create')
            ->once()
            ->with($requestData)
            ->andReturn($createRole);

        $service = new RoleService();
        $newRole = $service->createRole($mockRequest);

        $this->assertInstanceOf(Role::class, $newRole);
        $this->assertEquals("admin", $newRole->name);
    }

    public function test_update_role_returns_updated_role_on_success(): void
    {
        $role = new Role;
        $role->id = 1;
        $role->name = 'admin';
        $role->display_name = 'Admin';

        $data = ["name" => 'admin-test', "display_name" => "Admin-test"];

        $mockRequest = Mockery::mock(RoleRequest::class);
        $mockRequest->shouldReceive('validated')
            ->once()
            ->andReturn($data);

        $mock = Mockery::mock('alias:'.Role::class);
        $mock->shouldReceive('update')
            ->once()
            ->with($data)
            ->andReturn(true);

        $service = new RoleService();
        $result = $service->updateRole($role, $mockRequest);

        $this->assertInstanceOf(Role::class, $result);
//        $this->assertEquals($data['name'], $result->name);
    }

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
