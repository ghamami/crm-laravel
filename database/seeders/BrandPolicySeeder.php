<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\BrandPolicyLog;
use App\Models\BrandVersion;
use Illuminate\Database\Seeder;

class BrandPolicySeeder extends Seeder
{
    public function run(): void
    {
        if (Brand::count() === 0) {
            foreach ($this->brands() as $data) {
                $occasions = $data['occasions'] ?? [];
                unset($data['occasions']);

                $brand = Brand::create($data);

                foreach ($occasions as $occasion) {
                    $brand->occasions()->create($occasion);
                }
            }
        }

        // برای هر برند، نسخه‌ی اول و لاگ ایجاد را تضمین می‌کنیم.
        Brand::with('occasions')->get()->each(function (Brand $brand) {
            $snapshot = $brand->policySnapshot();

            BrandVersion::firstOrCreate(
                ['brand_id' => $brand->id, 'version' => 1],
                [
                    'action' => 'create',
                    'data' => $snapshot,
                    'actor_name' => 'مدیر فروش',
                    'actor_role' => 'modir',
                    'note' => 'ایجاد اولیه برند',
                    'created_at' => $brand->created_at ?? now(),
                    'updated_at' => $brand->created_at ?? now(),
                ]
            );

            $hasCreateLog = BrandPolicyLog::where('brand_id', $brand->id)
                ->where('action', 'create')
                ->exists();

            if (!$hasCreateLog) {
                BrandPolicyLog::create([
                    'brand_id' => $brand->id,
                    'brand_name' => $brand->name,
                    'actor_name' => 'مدیر فروش',
                    'actor_role' => 'modir',
                    'action' => 'create',
                    'note' => 'ایجاد برند',
                    'before' => null,
                    'after' => $snapshot,
                    'changes' => [[
                        'field' => 'created',
                        'label' => 'برند',
                        'before' => '—',
                        'after' => $brand->name,
                    ]],
                    'ip' => null,
                ]);
            }
        });
    }

    private function brands(): array
    {
        $monthly = [
            ['min_purchase' => 5_000_000, 'credit_ceiling' => 80_000_000, 'discount_ladder' => [
                ['from' => 5_000_000, 'to' => 20_000_000, 'percent' => 1],
                ['from' => 20_000_000, 'to' => 50_000_000, 'percent' => 2],
                ['from' => 50_000_000, 'to' => 100_000_000, 'percent' => 3],
            ]],
            ['min_purchase' => 10_000_000, 'credit_ceiling' => 150_000_000, 'discount_ladder' => [
                ['from' => 10_000_000, 'to' => 40_000_000, 'percent' => 1.5],
                ['from' => 40_000_000, 'to' => 90_000_000, 'percent' => 2.5],
            ]],
            ['min_purchase' => 2_500_000, 'credit_ceiling' => 50_000_000, 'discount_ladder' => []],
        ];

        $cheque = [
            ['duration_days' => 30, 'min_purchase' => 8_000_000, 'credit_ceiling' => 120_000_000, 'discount_ladder' => [
                ['from' => 8_000_000, 'to' => 30_000_000, 'percent' => 2],
                ['from' => 30_000_000, 'to' => 70_000_000, 'percent' => 4],
            ]],
            ['duration_days' => 45, 'min_purchase' => 15_000_000, 'credit_ceiling' => 200_000_000, 'discount_ladder' => [
                ['from' => 15_000_000, 'to' => 50_000_000, 'percent' => 2.5],
                ['from' => 50_000_000, 'to' => 120_000_000, 'percent' => 5],
            ]],
            ['duration_days' => 20, 'min_purchase' => 4_000_000, 'credit_ceiling' => 60_000_000, 'discount_ladder' => []],
        ];

        return [
            [
                'name' => 'زرین',
                'org_code' => 'ZRN-1001',
                'logo' => null,
                'payment_type' => 'both',
                'cash_discount' => 4,
                'cheque_discount' => 6,
                'price_change_percent' => 2.5,
                'special_discount' => 1,
                'monthly_terms' => $monthly[0],
                'cheque_terms' => $cheque[0],
                'is_active' => true,
                'current_version' => 1,
                'occasions' => [
                    ['title' => 'یلدا', 'discount_percent' => 7, 'starts_at_jalali' => '1405/09/25', 'ends_at_jalali' => '1405/10/05', 'is_active' => true],
                    ['title' => 'نوروز', 'discount_percent' => 5, 'starts_at_jalali' => '1405/12/25', 'ends_at_jalali' => '1406/01/15', 'is_active' => true],
                ],
            ],
            [
                'name' => 'آریا',
                'org_code' => 'ARY-1002',
                'logo' => null,
                'payment_type' => 'cheque',
                'cash_discount' => 0,
                'cheque_discount' => 8,
                'price_change_percent' => 1.5,
                'special_discount' => 2,
                'monthly_terms' => $monthly[1],
                'cheque_terms' => $cheque[1],
                'is_active' => true,
                'current_version' => 1,
                'occasions' => [
                    ['title' => 'جشنواره پایان پاییز', 'discount_percent' => 9, 'starts_at_jalali' => '1405/09/01', 'ends_at_jalali' => '1405/09/30', 'is_active' => true],
                ],
            ],
            [
                'name' => 'پارس',
                'org_code' => 'PRS-1003',
                'logo' => null,
                'payment_type' => 'cash',
                'cash_discount' => 3.5,
                'cheque_discount' => 0,
                'price_change_percent' => -2,
                'special_discount' => 0.5,
                'monthly_terms' => $monthly[2],
                'cheque_terms' => $cheque[2],
                'is_active' => true,
                'current_version' => 1,
                'occasions' => [
                    ['title' => 'تخفیف تابستانه', 'discount_percent' => 6, 'starts_at_jalali' => '1405/06/01', 'ends_at_jalali' => '1405/06/31', 'is_active' => true],
                ],
            ],
            [
                'name' => 'سام',
                'org_code' => 'SAM-1004',
                'logo' => null,
                'payment_type' => 'both',
                'cash_discount' => 5,
                'cheque_discount' => 7,
                'price_change_percent' => 3,
                'special_discount' => 1.5,
                'monthly_terms' => $monthly[0],
                'cheque_terms' => $cheque[1],
                'is_active' => true,
                'current_version' => 1,
                'occasions' => [
                    ['title' => 'ماه رمضان', 'discount_percent' => 8, 'starts_at_jalali' => '1406/01/10', 'ends_at_jalali' => '1406/02/10', 'is_active' => true],
                ],
            ],
            [
                'name' => 'آفتاب',
                'org_code' => 'AFT-1005',
                'logo' => null,
                'payment_type' => 'cheque',
                'cash_discount' => 0,
                'cheque_discount' => 5.5,
                'price_change_percent' => 0,
                'special_discount' => 1,
                'monthly_terms' => $monthly[1],
                'cheque_terms' => $cheque[0],
                'is_active' => true,
                'current_version' => 1,
                'occasions' => [
                    ['title' => 'یلدا', 'discount_percent' => 10, 'starts_at_jalali' => '1405/09/28', 'ends_at_jalali' => '1405/10/02', 'is_active' => true],
                ],
            ],
            [
                'name' => 'ماهان',
                'org_code' => 'MHN-1006',
                'logo' => null,
                'payment_type' => 'both',
                'cash_discount' => 2,
                'cheque_discount' => 4,
                'price_change_percent' => 1,
                'special_discount' => 0,
                'monthly_terms' => $monthly[2],
                'cheque_terms' => $cheque[2],
                'is_active' => true,
                'current_version' => 1,
                'occasions' => [],
            ],
            [
                'name' => 'کاسپین',
                'org_code' => 'CSP-1007',
                'logo' => null,
                'payment_type' => 'cash',
                'cash_discount' => 6,
                'cheque_discount' => 0,
                'price_change_percent' => -5,
                'special_discount' => 2.5,
                'monthly_terms' => $monthly[0],
                'cheque_terms' => $cheque[0],
                'is_active' => true,
                'current_version' => 1,
                'occasions' => [
                    ['title' => 'حراج ویژه انبار', 'discount_percent' => 12, 'starts_at_jalali' => '1405/09/10', 'ends_at_jalali' => '1405/09/20', 'is_active' => true],
                    ['title' => 'نوروز', 'discount_percent' => 6, 'starts_at_jalali' => '1405/12/20', 'ends_at_jalali' => '1406/01/10', 'is_active' => true],
                ],
            ],
            [
                'name' => 'البرز',
                'org_code' => 'ALB-1008',
                'logo' => null,
                'payment_type' => 'both',
                'cash_discount' => 4.5,
                'cheque_discount' => 6.5,
                'price_change_percent' => 2,
                'special_discount' => 1,
                'monthly_terms' => $monthly[1],
                'cheque_terms' => $cheque[1],
                'is_active' => true,
                'current_version' => 1,
                'occasions' => [
                    ['title' => 'روز البرز', 'discount_percent' => 5, 'starts_at_jalali' => '1405/09/12', 'ends_at_jalali' => '1405/09/16', 'is_active' => true],
                ],
            ],
        ];
    }
}
