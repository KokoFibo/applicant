<?php

namespace App\Support;

class ApplicantMeta
{
    public static function options(): array
    {
        $options = [];

        foreach (config('applicant.options') as $key => $list) {
            $options[$key] = collect($list)->map(fn ($value, $label) => array_is_list($list)
                ? ['value' => $value, 'label' => $value]
                : ['value' => $label, 'label' => $value])->values();
        }

        return $options;
    }

    public static function documents(CompanyContext $context): array
    {
        return collect($context->documents())->map(fn ($document, $key) => [
            'key' => $key,
            'label' => $document['label'],
            'required' => $document['required'],
            'max_files' => $document['max_files'],
            'hint' => $document['hint'],
        ])->values()->all();
    }
}
