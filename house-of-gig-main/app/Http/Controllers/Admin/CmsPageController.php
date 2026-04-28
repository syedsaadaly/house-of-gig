<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSectionField;
use Illuminate\Http\Request;

class CmsPageController extends Controller
{
    public function show(Page $page)
    {
        $page->load(['sections' => function($query) {
            $query->where('is_listable', 0)->orderBy('order');
        }, 'sections.fields.fieldData']);

        return view('admin.cms.index', compact('page'));
    }

    public function updatePageData(Request $request, Page $page)
    {
        try {
            foreach ($request->fields ?? [] as $fieldId => $value) {
                $field = PageSectionField::find($fieldId);

                if ($field) {
                    if ($field->is_multiple && $field->field_type !== 'image') {
                        $values = is_array($value) ? $value : [$value];

                        $filteredValues = array_filter($values, function($val) {
                            return !empty($val) || $val === '0';
                        });

                        if ($field->fieldData) {
                            $field->fieldData->value = !empty($filteredValues) ? json_encode(array_values($filteredValues)) : null;
                            $field->fieldData->save();
                        } else {
                            FieldData::create([
                                'page_section_field_id' => $fieldId,
                                'value' => !empty($filteredValues) ? json_encode(array_values($filteredValues)) : null
                            ]);
                        }

                    } else {
                        if ($field->field_type === 'image' && $request->hasFile("fields.{$fieldId}")) {
                            $field->clearMediaCollection('page-images');
                            $field->addMediaFromRequest("fields.{$fieldId}")
                                ->toMediaCollection('page-images');

                            if ($field->fieldData) {
                                $field->fieldData->value = $field->getFirstMediaUrl('page-images');
                                $field->fieldData->save();
                            } else {
                                FieldData::create([
                                    'page_section_field_id' => $fieldId,
                                    'value' => $field->getFirstMediaUrl('page-images')
                                ]);
                            }
                        } else {
                            if ($field->fieldData) {
                                $field->fieldData->value = $value;
                                $field->fieldData->save();
                            } else {
                                FieldData::create([
                                    'page_section_field_id' => $fieldId,
                                    'value' => $value
                                ]);
                            }
                        }
                    }
                }
            }

            return back()->with('success', 'Page content updated successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error updating page: ' . $e->getMessage());
        }
    }
}
