<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            [
                'id'    => 1,
                'title' => 'user_management_access',
            ],
            [
                'id'    => 2,
                'title' => 'permission_create',
            ],
            [
                'id'    => 3,
                'title' => 'permission_edit',
            ],
            [
                'id'    => 4,
                'title' => 'permission_show',
            ],
            [
                'id'    => 5,
                'title' => 'permission_delete',
            ],
            [
                'id'    => 6,
                'title' => 'permission_access',
            ],
            [
                'id'    => 7,
                'title' => 'role_create',
            ],
            [
                'id'    => 8,
                'title' => 'role_edit',
            ],
            [
                'id'    => 9,
                'title' => 'role_show',
            ],
            [
                'id'    => 10,
                'title' => 'role_delete',
            ],
            [
                'id'    => 11,
                'title' => 'role_access',
            ],
            [
                'id'    => 12,
                'title' => 'user_create',
            ],
            [
                'id'    => 13,
                'title' => 'user_edit',
            ],
            [
                'id'    => 14,
                'title' => 'user_show',
            ],
            [
                'id'    => 15,
                'title' => 'user_delete',
            ],
            [
                'id'    => 16,
                'title' => 'user_access',
            ],
            [
                'id'    => 17,
                'title' => 'slider_create',
            ],
            [
                'id'    => 18,
                'title' => 'slider_edit',
            ],
            [
                'id'    => 19,
                'title' => 'slider_show',
            ],
            [
                'id'    => 20,
                'title' => 'slider_delete',
            ],
            [
                'id'    => 21,
                'title' => 'slider_access',
            ],
            [
                'id'    => 22,
                'title' => 'product_management_access',
            ],
            [
                'id'    => 23,
                'title' => 'product_category_create',
            ],
            [
                'id'    => 24,
                'title' => 'product_category_edit',
            ],
            [
                'id'    => 25,
                'title' => 'product_category_show',
            ],
            [
                'id'    => 26,
                'title' => 'product_category_delete',
            ],
            [
                'id'    => 27,
                'title' => 'product_category_access',
            ],
            [
                'id'    => 28,
                'title' => 'sub_category_create',
            ],
            [
                'id'    => 29,
                'title' => 'sub_category_edit',
            ],
            [
                'id'    => 30,
                'title' => 'sub_category_show',
            ],
            [
                'id'    => 31,
                'title' => 'sub_category_delete',
            ],
            [
                'id'    => 32,
                'title' => 'sub_category_access',
            ],
            [
                'id'    => 33,
                'title' => 'child_category_create',
            ],
            [
                'id'    => 34,
                'title' => 'child_category_edit',
            ],
            [
                'id'    => 35,
                'title' => 'child_category_show',
            ],
            [
                'id'    => 36,
                'title' => 'child_category_delete',
            ],
            [
                'id'    => 37,
                'title' => 'child_category_access',
            ],
            [
                'id'    => 38,
                'title' => 'product_create',
            ],
            [
                'id'    => 39,
                'title' => 'product_edit',
            ],
            [
                'id'    => 40,
                'title' => 'product_show',
            ],
            [
                'id'    => 41,
                'title' => 'product_delete',
            ],
            [
                'id'    => 42,
                'title' => 'product_access',
            ],
            [
                'id'    => 43,
                'title' => 'project_management_access',
            ],
            [
                'id'    => 44,
                'title' => 'category_create',
            ],
            [
                'id'    => 45,
                'title' => 'category_edit',
            ],
            [
                'id'    => 46,
                'title' => 'category_show',
            ],
            [
                'id'    => 47,
                'title' => 'category_delete',
            ],
            [
                'id'    => 48,
                'title' => 'category_access',
            ],
            [
                'id'    => 49,
                'title' => 'project_create',
            ],
            [
                'id'    => 50,
                'title' => 'project_edit',
            ],
            [
                'id'    => 51,
                'title' => 'project_show',
            ],
            [
                'id'    => 52,
                'title' => 'project_delete',
            ],
            [
                'id'    => 53,
                'title' => 'project_access',
            ],
            [
                'id'    => 54,
                'title' => 'newslatter_create',
            ],
            [
                'id'    => 55,
                'title' => 'newslatter_edit',
            ],
            [
                'id'    => 56,
                'title' => 'newslatter_show',
            ],
            [
                'id'    => 57,
                'title' => 'newslatter_delete',
            ],
            [
                'id'    => 58,
                'title' => 'newslatter_access',
            ],
            [
                'id'    => 59,
                'title' => 'platform_create',
            ],
            [
                'id'    => 60,
                'title' => 'platform_edit',
            ],
            [
                'id'    => 61,
                'title' => 'platform_show',
            ],
            [
                'id'    => 62,
                'title' => 'platform_delete',
            ],
            [
                'id'    => 63,
                'title' => 'platform_access',
            ],
            [
                'id'    => 64,
                'title' => 'office_address_create',
            ],
            [
                'id'    => 65,
                'title' => 'office_address_edit',
            ],
            [
                'id'    => 66,
                'title' => 'office_address_show',
            ],
            [
                'id'    => 67,
                'title' => 'office_address_delete',
            ],
            [
                'id'    => 68,
                'title' => 'office_address_access',
            ],
            [
                'id'    => 69,
                'title' => 'client_create',
            ],
            [
                'id'    => 70,
                'title' => 'client_edit',
            ],
            [
                'id'    => 71,
                'title' => 'client_show',
            ],
            [
                'id'    => 72,
                'title' => 'client_delete',
            ],
            [
                'id'    => 73,
                'title' => 'client_access',
            ],
            [
                'id'    => 74,
                'title' => 'about_us_manage_access',
            ],
            [
                'id'    => 75,
                'title' => 'about_us_create',
            ],
            [
                'id'    => 76,
                'title' => 'about_us_edit',
            ],
            [
                'id'    => 77,
                'title' => 'about_us_show',
            ],
            [
                'id'    => 78,
                'title' => 'about_us_delete',
            ],
            [
                'id'    => 79,
                'title' => 'about_us_access',
            ],
            [
                'id'    => 80,
                'title' => 'about_service_create',
            ],
            [
                'id'    => 81,
                'title' => 'about_service_edit',
            ],
            [
                'id'    => 82,
                'title' => 'about_service_show',
            ],
            [
                'id'    => 83,
                'title' => 'about_service_delete',
            ],
            [
                'id'    => 84,
                'title' => 'about_service_access',
            ],
            [
                'id'    => 85,
                'title' => 'contact_create',
            ],
            [
                'id'    => 86,
                'title' => 'contact_edit',
            ],
            [
                'id'    => 87,
                'title' => 'contact_show',
            ],
            [
                'id'    => 88,
                'title' => 'contact_delete',
            ],
            [
                'id'    => 89,
                'title' => 'contact_access',
            ],
            [
                'id'    => 90,
                'title' => 'blog_create',
            ],
            [
                'id'    => 91,
                'title' => 'blog_edit',
            ],
            [
                'id'    => 92,
                'title' => 'blog_show',
            ],
            [
                'id'    => 93,
                'title' => 'blog_delete',
            ],
            [
                'id'    => 94,
                'title' => 'blog_access',
            ],
            [
                'id'    => 95,
                'title' => 'service_mangement_access',
            ],
            [
                'id'    => 96,
                'title' => 'servicee_page_create',
            ],
            [
                'id'    => 97,
                'title' => 'servicee_page_edit',
            ],
            [
                'id'    => 98,
                'title' => 'servicee_page_show',
            ],
            [
                'id'    => 99,
                'title' => 'servicee_page_delete',
            ],
            [
                'id'    => 100,
                'title' => 'servicee_page_access',
            ],
            [
                'id'    => 101,
                'title' => 'workflow_category_create',
            ],
            [
                'id'    => 102,
                'title' => 'workflow_category_edit',
            ],
            [
                'id'    => 103,
                'title' => 'workflow_category_show',
            ],
            [
                'id'    => 104,
                'title' => 'workflow_category_delete',
            ],
            [
                'id'    => 105,
                'title' => 'workflow_category_access',
            ],
            [
                'id'    => 106,
                'title' => 'workflow_service_create',
            ],
            [
                'id'    => 107,
                'title' => 'workflow_service_edit',
            ],
            [
                'id'    => 108,
                'title' => 'workflow_service_show',
            ],
            [
                'id'    => 109,
                'title' => 'workflow_service_delete',
            ],
            [
                'id'    => 110,
                'title' => 'workflow_service_access',
            ],
            [
                'id'    => 111,
                'title' => 'service_create',
            ],
            [
                'id'    => 112,
                'title' => 'service_edit',
            ],
            [
                'id'    => 113,
                'title' => 'service_show',
            ],
            [
                'id'    => 114,
                'title' => 'service_delete',
            ],
            [
                'id'    => 115,
                'title' => 'service_access',
            ],
            [
                'id'    => 116,
                'title' => 'award_list_create',
            ],
            [
                'id'    => 117,
                'title' => 'award_list_edit',
            ],
            [
                'id'    => 118,
                'title' => 'award_list_show',
            ],
            [
                'id'    => 119,
                'title' => 'award_list_delete',
            ],
            [
                'id'    => 120,
                'title' => 'award_list_access',
            ],
            [
                'id'    => 121,
                'title' => 'brand_create',
            ],
            [
                'id'    => 122,
                'title' => 'brand_edit',
            ],
            [
                'id'    => 123,
                'title' => 'brand_show',
            ],
            [
                'id'    => 124,
                'title' => 'brand_delete',
            ],
            [
                'id'    => 125,
                'title' => 'brand_access',
            ],
            [
                'id'    => 126,
                'title' => 'brand_list_create',
            ],
            [
                'id'    => 127,
                'title' => 'brand_list_edit',
            ],
            [
                'id'    => 128,
                'title' => 'brand_list_show',
            ],
            [
                'id'    => 129,
                'title' => 'brand_list_delete',
            ],
            [
                'id'    => 130,
                'title' => 'brand_list_access',
            ],
            [
                'id'    => 131,
                'title' => 'profile_password_edit',
            ],
        ];

        Permission::insert($permissions);
    }
}
