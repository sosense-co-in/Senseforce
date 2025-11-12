<?php
namespace App\Http\Controllers;

use App\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::query();

        // Add brand filter if specified
        if ($request->filled('brand')) {
            $query->where('brand', $request->input('brand'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhere('product_description', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        $documents = $query->paginate(10)->appends($request->only(['search', 'brand']));
        $brands = Document::select('brand')->distinct()->pluck('brand');

        return view('documents.index', compact('documents', 'brands'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        // Increase PHP limits just for this request
        ini_set('upload_max_filesize', '50M');
        ini_set('post_max_size', '50M');
        ini_set('max_execution_time', '300');

        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'product_description' => 'nullable|string',
            'brand' => 'required|string',
            'external_link' => 'nullable|url',
            'user_guide' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg|max:30048',
            'datasheet' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg|max:30048',
            'brochure' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg|max:30048',
        ]);

        $document = new Document([
            'product_name' => $validated['product_name'],
            'product_description' => $validated['product_description'],
            'brand' => $validated['brand'],
            'external_link' => $validated['external_link'] ?? null,
        ]);

        // Handle file uploads with proper paths
        foreach (['user_guide', 'datasheet', 'brochure'] as $fileType) {
            if ($request->hasFile($fileType)) {
                $file = $request->file($fileType);
                $path = $file->store("documents/{$fileType}s", 'public');
                $document->{"{$fileType}_path"} = $path;
            }
        }

        $document->save();

        return redirect()->route('documents.index')->with('success', 'Document added successfully!');
    }

    public function view($type, $id)
    {
        $document = Document::findOrFail($id);

        switch ($type) {
            case 'user_guide':
                $path = $document->user_guide_path;
                break;
            case 'datasheet':
                $path = $document->datasheet_path;
                break;
            case 'brochure':
                $path = $document->brochure_path;
                break;
            default:
                abort(404);
        }

        if (!$path || !Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $file = Storage::disk('public')->get($path);
        $type = Storage::disk('public')->mimeType($path);

        return response($file, 200)
            ->header('Content-Type', $type)
            ->header('Content-Disposition', 'inline; filename="'.basename($path).'"');
    }

    public function download($type, $id)
    {
        $document = Document::findOrFail($id);

        switch ($type) {
            case 'user_guide':
                $path = $document->user_guide_path;
                $displayName = str_replace(' ', '_', $document->product_name) . '_user_guide';
                break;
            case 'datasheet':
                $path = $document->datasheet_path;
                $displayName = str_replace(' ', '_', $document->product_name) . '_datasheet';
                break;
            case 'brochure':
                $path = $document->brochure_path;
                $displayName = str_replace(' ', '_', $document->product_name) . '_brochure';
                break;
            default:
                $path = null;
                break;
        }

        if (!$path || !Storage::disk('public')->exists($path)) {
            return back()->with('error', 'File not found');
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        return Storage::disk('public')->download($path, $displayName . '.' . $extension);
    }

    public function destroy($id)
    {
        $document = Document::findOrFail($id);

        // Delete associated files if they exist
        foreach (['user_guide_path', 'datasheet_path', 'brochure_path'] as $fileType) {
            if ($document->$fileType && Storage::disk('public')->exists($document->$fileType)) {
                Storage::disk('public')->delete($document->$fileType);
            }
        }

        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document deleted successfully!');
    }

    public function edit($id)
    {
        $document = Document::findOrFail($id);
        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, $id)
    {
        $document = Document::findOrFail($id);
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'product_description' => 'nullable|string',
            'brand' => 'required|string',
            'external_link' => 'nullable|url',
            'user_guide' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg|max:20048',
            'datasheet' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg|max:20048',
            'brochure' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg|max:20048',
        ]);
        $document->product_name = $validated['product_name'];
        $document->product_description = $validated['product_description'];
        $document->brand = $validated['brand'];
        $document->external_link = $validated['external_link'] ?? null;

        if ($request->hasFile('user_guide')) {
            $document->user_guide_path = $request->file('user_guide')->store('documents/user_guides');
        }
        if ($request->hasFile('datasheet')) {
            $document->datasheet_path = $request->file('datasheet')->store('documents/datasheets');
        }
        if ($request->hasFile('brochure')) {
            $document->brochure_path = $request->file('brochure')->store('documents/brochures');
        }

        $document->save();

        return redirect()->route('documents.index')->with('success', 'Document updated successfully!');
    }
}
