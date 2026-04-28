<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class ModuleController extends Controller
{
    public function index(Page $page)
    {
        $page->load(['sections' => function($query) {
            $query->where('is_listable', 1)
                  ->withCount('items')
                  ->with(['fields', 'items.fieldData']);
        }]);

        $listableSections = $page->sections->where('is_listable', 1);

        return view('admin.cms.listable-sections', compact('page', 'listableSections'));
    }
}
