<?php

namespace App\Http\Controllers\organization_structure;

use App\Http\Controllers\Controller;
use App\Models\organization_structure\DocumentType;
use Illuminate\Http\Request;

class DocumentTypeController extends Controller
{

    public function list(Request $request)
    {

        $query = DocumentType::orderBy('created_at', 'desc');

        if ($request->show_all) {
            $documentType = $query->get();
        } else {
            $documentType = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('organization_structure.document_type.table', compact('documentType'))->render();
        }

        return view('organization_structure.document_type.list', compact('documentType'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:document_types,name',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:required,optional',
        ]);

        DocumentType::create($validated);

        return response()->json(['msg' => translate('Document Type created successfully')]);
    }


    public function table(Request $request)
    {
        $query = DocumentType::query();

        if ($request->show_all) {
            $documentType = $query->get();
        } else {
            $documentType = $query->paginate(10);
        }

        return view('organization_structure.document_type.table', compact('documentType'));
    }


    public function edit(int $id)
    {
        $documentType = DocumentType::findOrFail($id);
        return response()->json($documentType);
    }


    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:document_types,name,' . $id,
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:required,optional',
        ]);

        $documentType = DocumentType::findOrFail($id);

        $documentType->update($validated);

        return response()->json(['msg' => translate('Document Type updated successfully')]);
    }


    public function delete(int $id)
    {
        $documentType = DocumentType::findOrFail($id);
        $documentType->delete();

        return response()->json([
            'msg' => translate('Document Type deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $documentType = $id ? DocumentType::findOrFail($id) : null;

        return view('organization_structure.document_type.form', compact('documentType'));
    }


    public function search_form(Request $request)
    {
        return view('organization_structure.document_type.search');
    }


    public function search_results(Request $request)
    {
        $query = DocumentType::query();
        if ($request->name) {
            $query->where("name", 'like', "%" . $request->name . "%");
        }

        $documentType = $query->paginate(10);
        return view('organization_structure.document_type.table', compact('documentType'))->render();
    }
}
