<?php

namespace App\Http\View\Composers;

use App\Models\Setting;
use Illuminate\View\View;

class LayoutComposer
{
    public function compose(View $view): void
    {
        $socialSettings = Setting::getCachedByGroup('social');
        $whatsappNumber = $socialSettings['whatsapp'] ?? '';
        $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);
        if (! empty($whatsappNumber) && ! str_starts_with($whatsappNumber, '972') && ! str_starts_with($whatsappNumber, '1')) {
            $whatsappNumber = '972'.ltrim($whatsappNumber, '0');
        }
        $whatsappMessage = urlencode(' مرحبا انا مهتم بالخدمة واريد مزيد من التفاصيل ');
        $whatsappUrl = ! empty($whatsappNumber) ? "https://wa.me/{$whatsappNumber}?text={$whatsappMessage}" : '#';

        $view->with(compact('whatsappUrl', 'whatsappNumber', 'socialSettings'));
    }
}
