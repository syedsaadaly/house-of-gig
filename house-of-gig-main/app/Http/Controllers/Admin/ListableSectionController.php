<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactDynamicMail;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionItem;
use App\Models\FieldData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ListableSectionController extends Controller
{
    public function index(Page $page)
    {
        $page->load(['sections' => function ($query) {
            $query->where('is_listable', 1)
                ->withCount('items')
                ->with(['fields', 'items.fieldData']);
        }]);

        $listableSections = $page->sections->where('is_listable', 1);

        return view('admin.cms.listable-sections', compact('page', 'listableSections'));
    }

    public function createItem(Page $page, PageSection $section)
    {
        $section->load('fields');
        return view('admin.cms.create-item', compact('page', 'section'));
    }

    public function storeItem(Request $request, Page $page, PageSection $section)
    {
        try {
            DB::beginTransaction();

            $maxOrder = PageSectionItem::where('page_section_id', $section->id)->max('order') ?? 0;

            $item = PageSectionItem::create([
                'page_section_id' => $section->id,
                'order' => $maxOrder + 1,
            ]);

            foreach ($request->fields ?? [] as $fieldId => $value) {
                $field = $section->fields->where('id', $fieldId)->first();

                if ($field) {
                    $fieldData = FieldData::create([
                        'page_section_field_id' => $fieldId,
                        'value' => $value,
                        'item_id' => $item->id,
                    ]);

                    if ($field->field_type === 'image' && $request->hasFile("fields.{$fieldId}")) {
                        $fieldData->clearMediaCollection('section-items');
                        $fieldData->addMediaFromRequest("fields.{$fieldId}")
                            ->toMediaCollection('section-items');

                        $fieldData->value = $fieldData->getFirstMediaUrl('section-items');
                        $fieldData->save();
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.cms-builder.pages.listable-sections.index', $page->id)
                ->with('success', 'Item created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating item: ' . $e->getMessage());
        }
    }

    public function editItem(Page $page, PageSection $section, PageSectionItem $item)
    {
        $item->load('fieldData.field');
        $section->load('fields');

        return view('admin.cms.edit-item', compact('page', 'section', 'item'));
    }

    public function updateItem(Request $request, Page $page, PageSection $section, PageSectionItem $item)
    {
        try {
            DB::beginTransaction();

            foreach ($request->fields ?? [] as $fieldId => $value) {
                $field = $section->fields->where('id', $fieldId)->first();

                if ($field) {
                    $fieldData = FieldData::where('page_section_field_id', $fieldId)
                        ->where('item_id', $item->id)
                        ->first();

                    if ($fieldData) {
                        if ($field->field_type === 'image' && $request->hasFile("fields.{$fieldId}")) {
                            $fieldData->clearMediaCollection('section-items');
                            $fieldData->addMediaFromRequest("fields.{$fieldId}")
                                ->toMediaCollection('section-items');

                            $fieldData->value = $fieldData->getFirstMediaUrl('section-items');
                            $fieldData->save();
                        } else {
                            $fieldData->value = $value;
                            $fieldData->save();
                        }
                    } else {
                        $fieldData = FieldData::create([
                            'page_section_field_id' => $fieldId,
                            'value' => $value,
                            'item_id' => $item->id,
                        ]);

                        if ($field->field_type === 'image' && $request->hasFile("fields.{$fieldId}")) {
                            $fieldData->clearMediaCollection('section-items');
                            $fieldData->addMediaFromRequest("fields.{$fieldId}")
                                ->toMediaCollection('section-items');

                            $fieldData->value = $fieldData->getFirstMediaUrl('section-items');
                            $fieldData->save();
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.cms-builder.pages.listable-sections.index', $page->id)
                ->with('success', 'Item updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating item: ' . $e->getMessage());
        }
    }

    public function destroyItem(Page $page, PageSection $section, PageSectionItem $item)
    {
        try {
            FieldData::where('item_id', $item->id)->delete();

            $item->delete();

            return redirect()->route('admin.cms-builder.pages.listable-sections.index', $page->id)
                ->with('success', 'Item deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting item: ' . $e->getMessage());
        }
    }

    public function frontStoreItem(Request $request, Page $page, PageSection $section)
    {
        try {
            DB::beginTransaction();

            $maxOrder = PageSectionItem::where('page_section_id', $section->id)->max('order') ?? 0;

            $item = PageSectionItem::create([
                'page_section_id' => $section->id,
                'order' => $maxOrder + 1,
            ]);

            $formattedFields = [];

            foreach ($request->fields ?? [] as $fieldId => $value) {
                $field = $section->fields->where('id', $fieldId)->first();

                if ($field) {
                    $fieldData = FieldData::create([
                        'page_section_field_id' => $fieldId,
                        'value' => $value,
                        'item_id' => $item->id,
                    ]);

                    if ($field->field_type === 'image' && $request->hasFile("fields.{$fieldId}")) {
                        $fieldData->clearMediaCollection('section-items');
                        $fieldData->addMediaFromRequest("fields.{$fieldId}")
                                 ->toMediaCollection('section-items');

                        $fieldData->value = $fieldData->getFirstMediaUrl('section-items');
                        $fieldData->save();
                    }
                    $formattedFields[$field->field_name] = $fieldData->value;
                }
            }

            Mail::to(config('mail.from.address'))->send(new ContactDynamicMail($formattedFields));

            DB::commit();

            return redirect()->back()->with('success', 'Form Submit');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating item: ' . $e->getMessage());
        }
    }
}
