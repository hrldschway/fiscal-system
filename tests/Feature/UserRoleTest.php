<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use App\Console\Commands\FillRoles;
use App\Console\Commands\ManageUserRoles;
use App\Console\Commands\PruneRoles;
use App\Console\Commands\SetRoles;
use App\Services\RoleService;

class UserRoleTest extends TestCase
{
    public function testHasUsersTable()
    {
        $this->assertTrue(Schema::hasTable('users'));
    }

    public function testUsersTableHasExpectedColumns()
    {
        $this->assertTrue(
            Schema::hasColumns('users', [
                'id', 'name', 'email', 'password', 'gender', 'active'
            ]), 1
        );
    }

    public function testHasRolesTable()
    {
        $this->assertTrue(Schema::hasTable('roles'));
    }

    public function testRolesTableHasExpectedColumns()
    {
        $this->assertTrue(
            Schema::hasColumns('users', [
                'id', 'name'
            ]), 1
        );
    }

    public function testHasRoleUserTable()
    {
        $this->assertTrue(Schema::hasTable('role_user'));
    }
    
    public function testRoleUserTableHasExpectedColumns()
    {
        $this->assertTrue(
            Schema::hasColumns('role_user', [
                'user_id', 'role_id'
            ]), 1
        );
    }

    public function testHasFillRolesCommand()
    {
        $this->assertTrue(class_exists(FillRoles::class));
    }

    public function testHasRoleService()
    {
        $this->assertTrue(class_exists(RoleService::class));
    }

    public function testRoleServiceHasFillRolesMethod()
    {
        $this->assertTrue(method_exists(RoleService::class, 'fillRoles'));
    }

    public function testUserRoleEnumValuesHasRolesTableRecord()
    {
        $userRoles = UserRole::getValues();

        foreach($userRoles as $userRole) {
            $exists = Role::where('name', $userRole)->exists();

            $this->assertTrue($exists);
        }
    }

    public function testAUserHasRoles()
    {
        $user = User::firstOrCreate(['email' => 'raulitocborreros@gmail.com'], [
            'name' => 'Raulito Borreros',
            'password' => Hash::make('admin123'),
            'gender' => 'Male',
            'active' => '1',
        ]);

        $this->call('php artisan role:fill', 1);

        $this->assertInstanceOf('Illuminate\Database\Eloquent\Collection', $user->roles);
    }
    
    public function testARoleHasUsers()
    {
        $role = Role::find(1);

        if(!$role) {
            $this->call('php artisan role:fill', 1);
        }

        $user = User::firstOrCreate(['email' => 'raulitocborreros@gmail.com'], [
            'name' => 'Raulito Borreros',
            'password' => Hash::make('admin123'),
            'gender' => 'Male',
            'active' => '1',
        ]);

        $users = User::all();

        $this->assertInstanceOf('Illuminate\Database\Eloquent\Collection', $role->users);
    }

    public function testHasManageUserRolesCommand()
    {
        $this->assertTrue(class_exists(ManageUserRoles::class));
    }
    
    public function testHasPruneRolesCommand()
    {
        $this->assertTrue(class_exists(ManageUserRoles::class));
    }
        
    public function testHasSetRolesCommand()
    {
        $this->assertTrue(class_exists(ManageUserRoles::class));
    }
}
