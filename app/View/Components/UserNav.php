<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Melbedran\RolePermession\Support\AbilityManager;

class UserNav extends Component
{

    public array $items;
    public function __construct(AbilityManager $abilities)
    {
        $user = Auth::guard('web')->user();
        $abilitiesNav = $abilities->filterNav(
            config('user-nav', []),
            $user
        );
        $this->items = collect($abilitiesNav)
            ->filter(function (array $item) {
                if (!empty($item['children'])) {
                    return count($item['children']) > 0;
                }
                return true;
            })
            ->values()
            ->all();
    }
    public function render(): View
    {
        return view('components.user-nav', [
            'items' => $this->items,
        ]);
    }
}
