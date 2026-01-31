<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ViewModeController extends Controller
{
    /**
     * PC表示 / 携帯表示の切り替え（session に保存）
     */
    public function __invoke(Request $request, string $mode): RedirectResponse
    {
        if (in_array($mode, ['mobile', 'desktop'], true)) {
            session(['view_mode' => $mode]);
        }
        return redirect()->back();
    }
}
