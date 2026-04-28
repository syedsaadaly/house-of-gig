<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use App\Models\FieldData;
use App\Models\PageSectionItem;
use Illuminate\Http\Request;

class PageController extends Controller
{
    
    public function index()
    {
        $pages = Page::withCount('sections')->latest()->paginate(10);
        return view('admin.cms-builder.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.cms-builder.create');
    }

    public function store(Request $request)
    {

        $page = Page::create([
            'name' => $request->input('page.name'),
            'slug' => \Str::slug($request->input('page.name')),
            'is_cms' => $request->is_cms ? 1 : 0,
            'icon' => $request->icon,
        ]);

        foreach ($request->input('section', []) as $sectionKey => $sectionData) {
            $sectionInfo = $sectionData['data'] ?? [];
            $fieldsGroup = $sectionData['fields'] ?? [];

            $isListable = isset($sectionInfo['is_listable']) && $sectionInfo['is_listable'] == 1;

            $pageSection = PageSection::create([
                'page_id' => $page->id,
                'section_name' => $sectionInfo['name'] ?? $sectionKey,
                'order' => $sectionInfo['order'] ?? 0,
                'section_type' => $sectionInfo['section_type'] ?? '',
                'is_listable' => $isListable,
            ]);

            $fieldNames = $fieldsGroup['field_name'] ?? [];
            $fieldTypes = $fieldsGroup['field_type'] ?? [];
            $fieldValues = $fieldsGroup['value'] ?? [];
            $fieldMultiples = $fieldsGroup['is_multiple'] ?? [];

            $defaultItem = null;
            if ($isListable) {
                $defaultItem = PageSectionItem::create([
                    'page_section_id' => $pageSection->id,
                    'order' => 1,
                ]);
            }

            foreach ($fieldNames as $index => $fieldName) {
                if (empty($fieldName)) continue;

                $pageSectionField = PageSectionField::create([
                    'page_section_id' => $pageSection->id,
                    'field_name' => $fieldName,
                    'field_type' => $fieldTypes[$index] ?? 'input',
                    'is_multiple' => ($fieldMultiples[$index] ?? 'off') === 'on',
                    'default_value' => $fieldValues[$index] ?? null,
                ]);

                FieldData::create([
                    'page_section_field_id' => $pageSectionField->id,
                    'value' => $fieldValues[$index] ?? '',
                ]);
            }

        }

        return redirect()->route('admin.cms-builder.pages.index')->with('success', 'Page and its sections added successfully!');
    }

    public function show(string $id)
    {
        $page = Page::with(['sections.fields.fieldData'])->findOrFail($id);
        return view('admin.cms-builder.show', compact('page'));
    }

    public function edit(string $id)
    {
        $page = Page::with([
            'sections' => function ($q) {
                $q->orderBy('order', 'asc');
            },
            'sections.fields.fieldData'
        ])->findOrFail($id);

        $relatedPages = Page::select(['id', 'name'])->whereNot('id', $id)->get();

        $pageRelationTypes = PageSection::$RELATIONSHIP_TYPES;
        $pageRelations = PageSection::ELOQUENT_METHOD_MAP;

        return view('admin.cms-builder.edit', compact('page', 'relatedPages', 'pageRelationTypes', 'pageRelations'));
    }

    public function update(Request $request, string $id)
    {
        $page = Page::findOrFail($id);

        $page->update([
            'name' => $request->input('page.name'),
            'slug' => \Str::slug($request->input('page.name')),
            'is_cms' => $request->is_cms ? 1 : 0,
            'icon' => $request->icon,
        ]);

        $incomingSections = $request->input('section', []);

        $existingSectionIds = $page->sections()->pluck('id')->toArray();
        $receivedSectionIds = [];

        foreach ($incomingSections as $sectionKey => $sectionData) {
            $sectionInfo = $sectionData['data'] ?? [];
            $fieldsGroup = $sectionData['fields'] ?? [];

            $rawId = $sectionInfo['id'] ?? null;
            $sectionId = str_replace('section-', '', $rawId);

            $isExisting = is_numeric($sectionId);

            if (!is_null($sectionInfo['relation'])) {
                $relationship = PageSection::getRelationMapping($sectionInfo['relation']);
            }

            if ($isExisting) {
                $pageSection = PageSection::find($sectionId);

                if (!is_null($sectionInfo['relation'])) {
                    $relationship = PageSection::getRelationMapping($sectionInfo['relation']);
                }

                $pageSection->update([
                    'section_name' => $sectionInfo['name'] ?? '',
                    'order' => $sectionInfo['order'] ?? 0,
                    'section_type' => $sectionInfo['section_type'] ?? '',
                    'is_listable' => ($sectionInfo['is_listable'] ?? 0),
                    'related_section_id' => $sectionInfo['related_section_id'] ?? null,
                    'relation_type' => $relationship['direction'] ?? null,
                    'relation' => $relationship['method'] ?? null,
                ]);

                $receivedSectionIds[] = $pageSection->id;

            } else {
                $pageSection = PageSection::create([
                    'page_id' => $page->id,
                    'section_name' => $sectionInfo['name'] ?? '',
                    'order' => $sectionInfo['order'] ?? 0,
                    'section_type' => $sectionInfo['section_type'] ?? '',
                    'is_listable' => ($sectionInfo['is_listable'] ?? 0),
                    'related_section_id' => $sectionInfo['related_section_id'] ?? null,
                    'relation_type' => $relationship['direction'] ?? null,
                    'relation' => $relationship['method'] ?? null,
                ]);
            }

            $existingFieldIds = $pageSection->fields()->pluck('id')->toArray();
            $submittedFieldIds = [];

            foreach ($fieldsGroup as $fieldIndex => $fieldData) {

                if (empty($fieldData['field_name'])) continue;

                $fieldId = $fieldData['id'] ?? null;

                if ($pageSection->is_listable) {

                    if ($fieldId && in_array($fieldId, $existingFieldIds)) {

                        PageSectionField::find($fieldId)->update([
                            'field_name' => $fieldData['field_name'],
                            'field_type' => $fieldData['field_type'],
                            'is_multiple' => isset($fieldData['is_multiple']) ? 1 : 0,
                        ]);

                        $submittedFieldIds[] = $fieldId;

                    } else {

                        $newField = PageSectionField::create([
                            'page_section_id' => $pageSection->id,
                            'field_name' => $fieldData['field_name'],
                            'field_type' => $fieldData['field_type'],
                            'is_multiple' => isset($fieldData['is_multiple']) ? 1 : 0,
                        ]);

                        $submittedFieldIds[] = $newField->id;
                    }

                    continue;
                }

                $fieldValue = $fieldData['value'] ?? '';

                if ($fieldData['field_type'] === 'image' &&
                    $request->hasFile("section.$sectionKey.fields.$fieldIndex.value")) {

                    $file = $request->file("section.$sectionKey.fields.$fieldIndex.value");
                    $fieldValue = $file->store('page-images', 'public');
                } elseif ($fieldData['field_type'] === 'image') {
                    $fieldValue = $fieldData['current_value'] ?? '';
                }

                if ($fieldId && in_array($fieldId, $existingFieldIds)) {

                    $existingField = PageSectionField::find($fieldId);

                    $existingField->update([
                        'field_name' => $fieldData['field_name'],
                        'field_type' => $fieldData['field_type'],
                        'is_multiple' => isset($fieldData['is_multiple']) ? 1 : 0,
                    ]);

                    $existingField->fieldData->update([
                        'value' => $fieldValue,
                    ]);

                    $submittedFieldIds[] = $fieldId;

                } else {

                    $newField = PageSectionField::create([
                        'page_section_id' => $pageSection->id,
                        'field_name' => $fieldData['field_name'],
                        'field_type' => $fieldData['field_type'],
                        'is_multiple' => isset($fieldData['is_multiple']) ? 1 : 0,
                    ]);

                    FieldData::create([
                        'page_section_field_id' => $newField->id,
                        'value' => $fieldValue,
                    ]);
                }
            }

            $fieldsToDelete = array_diff($existingFieldIds, $submittedFieldIds);
            if (!empty($fieldsToDelete)) {
                PageSectionField::whereIn('id', $fieldsToDelete)->delete();
            }
        }

        $sectionsToDelete = array_diff($existingSectionIds, $receivedSectionIds);
        PageSection::whereIn('id', $sectionsToDelete)->delete();

        return redirect()->route('admin.cms-builder.pages.index')->with('success', 'Page updated successfully!');
    }

    public function destroy(string $id)
    {
        $page = Page::findOrFail($id);
        $page->delete();

        return redirect()->route('admin.cms-builder.pages.index')->with('success', 'Page deleted successfully!');
    }
}
