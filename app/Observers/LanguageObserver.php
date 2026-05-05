<?php

namespace App\Observers;

use App\Models\Language;

final class LanguageObserver
{
    public function created(Language $language): void
    {
        if ($language->is_default) {
            $this->isDefault($language);
        }
    }

    public function updated(Language $language): void
    {
        if ($language->is_default && $language->isDirty('is_default')) {
            $this->isDefault($language);
        }
    }

    private function isDefault(Language $language): void
    {
        Language::query()
            ->where('id', '!=', $language->id)
            ->where('is_default', true)
            ->update(['is_default' => false]);
    }
}
