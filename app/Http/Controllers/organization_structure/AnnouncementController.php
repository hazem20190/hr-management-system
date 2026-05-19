<?php

namespace App\Http\Controllers\organization_structure;

use App\Http\Controllers\Controller;
use App\Http\Requests\organization_structure\AnnouncementRequest;
use App\Models\employee\Branch;
use App\Models\employee\Department;
use App\Models\organization_structure\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{

    public function list(Request $request)
    {

        $query = Announcement::with(['branch', 'department'])->orderBy('created_at', 'desc');

        if ($request->show_all) {
            $announcement = $query->get();
        } else {
            $announcement = $query->paginate(10);
        }

        if ($request->ajax()) {
            return view('organization_structure.announcement.table', compact('announcement'))->render();
        }

        return view('organization_structure.announcement.list', compact('announcement'));
    }


    public function store(AnnouncementRequest $request)
    {
        $validated = $request->validated();



        if ($request->hasFile('document_path')) {
            $validated['document_path'] = $request->file('document_path')->store('organization_structure/Documents', 'public');
        }

        Announcement::create($validated);

        return response()->json(['msg' => translate('Announcement created successfully')]);
    }


    public function table(Request $request)
    {
        $query = Announcement::with(['branch', 'department']);

        if ($request->show_all) {
            $announcement = $query->get();
        } else {
            $announcement = $query->paginate(10);
        }

        return view('organization_structure.announcement.table', compact('announcement'));
    }


    public function edit(int $id)
    {
        $announcement = Announcement::findOrFail($id);
        return response()->json($announcement);
    }


    public function update(AnnouncementRequest $request, int $id)
    {
        $validated = $request->validated();

        $announcement = Announcement::findOrFail($id);

        if ($request->hasFile('document_path')) {
            if ($announcement->document_path) {
                Storage::disk('public')->delete($announcement->document_path);
            }
            $validated['document_path'] = $request->file('document_path')->store('organization_structure/Documents', 'public');
        }

        $announcement->update($validated);

        return response()->json(['msg' => translate('Announcement updated successfully')]);
    }


    public function delete(int $id)
    {
        $announcement = Announcement::findOrFail($id);

        if ($announcement->document_path) {
            Storage::disk('public')->delete($announcement->document_path);
        }

        $announcement->delete();

        return response()->json([
            'msg' => translate('Announcement deleted successfully'),
            'status' => 200,
        ]);
    }


    public function form(Request $request)
    {
        $id = $request->id ?? null;
        $announcement = $id ? Announcement::with(['branch', 'department'])->findOrFail($id) : null;
        $branches = Branch::select(['id', 'name'])->where('status', 'active')->get();
        $departments = Department::select(['id', 'name', 'branch_id'])->where('status', 'active')->get();

        return view('organization_structure.announcement.form', compact('announcement', 'branches', 'departments'));
    }


    public function search_form(Request $request)
    {
        return view('organization_structure.announcement.search');
    }


    public function search_results(Request $request)
    {
        $query = Announcement::with(['branch', 'department']);
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->where("name", 'like', "%" . $request->name . "%")
                    ->orWhereHas('branch', function ($q2) use ($request) {
                        $q2->where("name", 'like', "%" . $request->name . "%");
                    })->orWhereHas('department', function ($q2) use ($request) {
                        $q2->where("name", 'like', "%" . $request->name . "%");
                    });
            });
        }

        $announcement = $query->paginate(10);
        return view('organization_structure.announcement.table', compact('announcement'))->render();
    }
}
