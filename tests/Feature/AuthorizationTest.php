<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\UserScope;
use App\Models\School;
use App\Models\Ward;
use App\Models\District;
use App\Models\Region;

class AuthorizationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'UserSeeder']);
    }

    /**
     * Test that super admin can access any resource
     */
    public function test_super_admin_can_access_any_resource()
    {
        $admin = User::where('email', 'admin@example.com')->first();
        
        $this->assertTrue(
            $admin->canAccessResource(
                resourceRegionId: 999,
                resourceDistrictId: 999,
                resourceWardId: 999,
                resourceSchoolId: 999
            )
        );
    }

    /**
     * Test that AEM can access resources in their region only
     */
    public function test_aem_can_access_own_region()
    {
        $aem = User::where('email', 'aem@example.com')->first();
        
        // Should have access to region 1
        $this->assertTrue(
            $aem->canAccessResource(resourceRegionId: 1)
        );
    }

    /**
     * Test that AEM cannot access other region
     */
    public function test_aem_cannot_access_other_region()
    {
        $aem = User::where('email', 'aem@example.com')->first();
        
        // Should NOT have access to region 2
        $this->assertFalse(
            $aem->canAccessResource(resourceRegionId: 2)
        );
    }

    /**
     * Test that AET can access resources in their district
     */
    public function test_aet_can_access_own_district()
    {
        $aet = User::where('email', 'aet@example.com')->first();
        
        // Should have access to district 1 in region 1
        $this->assertTrue(
            $aet->canAccessResource(
                resourceRegionId: 1,
                resourceDistrictId: 1
            )
        );
    }

    /**
     * Test that AET cannot access other district
     */
    public function test_aet_cannot_access_other_district()
    {
        $aet = User::where('email', 'aet@example.com')->first();
        
        // Should NOT have access to district 2
        $this->assertFalse(
            $aet->canAccessResource(
                resourceDistrictId: 2
            )
        );
    }

    /**
     * Test that headteacher can access resources in their school
     */
    public function test_headteacher_can_access_own_school()
    {
        $ht = User::where('email', 'headteacher@example.com')->first();
        
        // Should have access to school 1
        $this->assertTrue(
            $ht->canAccessResource(resourceSchoolId: 1)
        );
    }

    /**
     * Test that headteacher cannot access other school
     */
    public function test_headteacher_cannot_access_other_school()
    {
        $ht = User::where('email', 'headteacher@example.com')->first();
        
        // Should NOT have access to school 2
        $this->assertFalse(
            $ht->canAccessResource(resourceSchoolId: 2)
        );
    }

    /**
     * Test that user without scope cannot access anything
     */
    public function test_user_without_scope_cannot_access()
    {
        // Create a user without scope
        $user = User::create([
            'name' => 'No Scope User',
            'email' => 'noscope@example.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('aem');
        
        // Should NOT have access to anything
        $this->assertFalse(
            $user->canAccessResource(resourceRegionId: 1)
        );
    }
}
