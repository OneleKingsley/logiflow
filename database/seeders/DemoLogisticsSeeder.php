<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DemoLogisticsSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Password123!');
        $now = now();

        // 1. Plans
        if (Schema::hasTable('plans')) {
            $plans = [
                [
                    'slug' => 'starter',
                    'name' => 'Starter',
                    'tagline' => 'For small fleets getting organised.',
                    'price' => 15000,
                    'max_deliveries' => 200,
                    'max_riders' => 5,
                    'max_staff' => 3,
                    'active' => true,
                    'is_popular' => false,
                    'features' => json_encode([
                        'Up to 200 deliveries/month',
                        '5 riders, 3 staff accounts',
                        'Branded SMS notifications',
                        'Public tracking page',
                    ]),
                ],
                [
                    'slug' => 'growth',
                    'name' => 'Growth',
                    'tagline' => 'For dispatch companies scaling fast.',
                    'price' => 35000,
                    'max_deliveries' => 1000,
                    'max_riders' => 25,
                    'max_staff' => 10,
                    'active' => true,
                    'is_popular' => true,
                    'features' => json_encode([
                        'Up to 1,000 deliveries/month',
                        '25 riders, 10 staff accounts',
                        'Reconciliation & reporting',
                        'Priority support',
                    ]),
                ],
                [
                    'slug' => 'pro',
                    'name' => 'Pro',
                    'tagline' => 'For high-volume, multi-branch operators.',
                    'price' => 60000,
                    'max_deliveries' => null,
                    'max_riders' => null,
                    'max_staff' => 50,
                    'active' => true,
                    'is_popular' => false,
                    'features' => json_encode([
                        'Unlimited deliveries & riders',
                        '50 staff accounts',
                        'Advanced analytics & exports',
                        'Dedicated account manager',
                    ]),
                ],
            ];

            foreach ($plans as $plan) {
                $slug = $plan['slug'];
                $values = collect($plan)->except('slug')->all();
                $values['updated_at'] = $now;

                $existing = DB::table('plans')->where('slug', $slug)->first();
                if ($existing) {
                    DB::table('plans')->where('slug', $slug)->update($values);
                } else {
                    DB::table('plans')->insert(array_merge(
                        ['slug' => $slug, 'created_at' => $now],
                        $values
                    ));
                }
            }
        }

        // 2. Companies (key by email/name if id is auto-increment int)
        $companyIds = [];
        if (Schema::hasTable('companies')) {
            $companyColumns = Schema::getColumnListing('companies');
            $nameCol = collect(['name', 'company_name', 'title', 'business_name'])
                ->first(fn ($col) => in_array($col, $companyColumns, true));

            if ($nameCol) {
                $companies = [
                    [
                        'key' => 'lagos_swift',
                        'name' => 'EkoSwift Logistics Ltd',
                        'email' => 'ops@ekoswift.ng',
                        'phone' => '+2348031112201',
                    ],
                    [
                        'key' => 'abuja_crest',
                        'name' => 'AbujaCrest Dispatch',
                        'email' => 'hello@abujacrest.ng',
                        'phone' => '+2348094445502',
                    ],
                ];

                foreach ($companies as $company) {
                    $row = [$nameCol => $company['name'], 'updated_at' => $now];
                    if (in_array('email', $companyColumns, true)) {
                        $row['email'] = $company['email'];
                    }
                    if (in_array('phone', $companyColumns, true)) {
                        $row['phone'] = $company['phone'];
                    }
                    if (in_array('status', $companyColumns, true)) {
                        $row['status'] = 'active';
                    }

                    $lookupCol = in_array('email', $companyColumns, true) ? 'email' : $nameCol;
                    $lookupVal = $lookupCol === 'email' ? $company['email'] : $company['name'];

                    $existing = DB::table('companies')->where($lookupCol, $lookupVal)->first();
                    if ($existing) {
                        DB::table('companies')->where('id', $existing->id)->update($row);
                        $id = $existing->id;
                    } else {
                        $id = DB::table('companies')->insertGetId(array_merge(
                            [$lookupCol => $lookupVal, 'created_at' => $now],
                            $row
                        ));
                    }
                    $companyIds[$company['key']] = $id;
                }
            }
        }

        // 3. Users: Platform Admin, Owners, Dispatchers, Riders
        $users = [
            ['name' => 'Tunde Adeyemi', 'email' => 'admin@logiflow.ng', 'role' => 'platform_admin', 'company_key' => null],
            ['name' => 'Chinedu Okafor', 'email' => 'owner@ekoswift.ng', 'role' => 'company_owner', 'company_key' => 'lagos_swift'],
            ['name' => 'Amina Bello', 'email' => 'owner@abujacrest.ng', 'role' => 'company_owner', 'company_key' => 'abuja_crest'],
            ['name' => 'Bola Adewale', 'email' => 'dispatch.lagos@ekoswift.ng', 'role' => 'dispatcher', 'company_key' => 'lagos_swift'],
            ['name' => 'Ngozi Nwosu', 'email' => 'dispatch.abuja@abujacrest.ng', 'role' => 'dispatcher', 'company_key' => 'abuja_crest'],
            ['name' => 'Ibrahim Musa', 'email' => 'rider1@ekoswift.ng', 'role' => 'rider', 'company_key' => 'lagos_swift'],
            ['name' => 'Emeka Eze', 'email' => 'rider2@ekoswift.ng', 'role' => 'rider', 'company_key' => 'lagos_swift'],
            ['name' => 'Sadiq Abdullahi', 'email' => 'rider1@abujacrest.ng', 'role' => 'rider', 'company_key' => 'abuja_crest'],
        ];

        $hasRole = Schema::hasColumn('users', 'role');
        $hasCompanyId = Schema::hasColumn('users', 'company_id');

        foreach ($users as $u) {
            $attributes = [
                'name' => $u['name'],
                'password' => $password,
                'email_verified_at' => $now,
            ];
            if ($hasRole) {
                $attributes['role'] = $u['role'];
            }
            if ($hasCompanyId) {
                $attributes['company_id'] = $u['company_key'] ? ($companyIds[$u['company_key']] ?? null) : null;
            }

            User::updateOrCreate(['email' => $u['email']], $attributes);
        }
    }
}