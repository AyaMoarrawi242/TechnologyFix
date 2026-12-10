<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Melbedran\RolePermession\Support\AbilityManager;
use Illuminate\View\Component;

class AdminNav extends Component
{
    public array $items;
    public function __construct(AbilityManager $abilities)
    {
        $user = Auth::guard('admin')->user();
        //filterNav  فلترى عناصر القائمة بناءا على الصلاحيات
        $abilitiesNav = $abilities->filterNav(
            config('admin-nav', []),
            $user
        );
        // لاتظهر مجموعة فارغة بعد فلترة الاولاد
        $this->items = collect($abilitiesNav)
            //filter  كل مرة بتمرر العنصر على التابع
            ->filter(function (array $item) {
                if (!empty($item['children'])) {
                    return count($item['children']) > 0;
                }
                //للعناصر الي ماعندها اولاد
                return true;
            })
            ->values()
            ->all();
    }
    public function render(): View
    {
        return view('components.admin-nav', [
            'items' => $this->items,
        ]);
    }
}
