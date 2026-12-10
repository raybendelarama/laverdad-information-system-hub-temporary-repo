<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSystemPortalRequest;
use App\Http\Requests\UpdateSystemPortalRequest;
use App\Models\SystemPortal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SystemPortalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $search = \is_string($search) ? trim($search) : '';

        $departments = SystemPortal::query()
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $category = $request->query('category', 'all');
        $category = \is_string($category) && $departments->contains($category) ? $category : 'all';

        $status = $request->query('status', 'all');
        $status = \is_string($status) && \in_array($status, ['all', 'pending', 'published'], true)
            ? $status
            : 'all';

        $sortableColumns = ['title', 'department', 'status', 'created_at'];
        $sort = $request->query('sort', 'title');
        $sort = \is_string($sort) && \in_array($sort, $sortableColumns, true) ? $sort : 'title';

        $direction = $request->query('direction', 'asc');
        $direction = \is_string($direction) && \in_array($direction, ['asc', 'desc'], true)
            ? $direction
            : 'asc';

        $portals = SystemPortal::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%")
                        ->orWhere('url', 'like', "%{$search}%");
                });
            })
            ->when($category !== 'all', fn ($query) => $query->where('department', $category))
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('system-portal-management', [
            'portals' => $portals,
            'departments' => $departments,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function store(StoreSystemPortalRequest $request)
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image'], $data['remove_image']);

        if ($image !== null) {
            $imagePath = $image->store('system-portals', 'public');
            if ($imagePath === false) {
                throw new RuntimeException('Unable to store the uploaded system portal image.');
            }

            $data['image'] = $imagePath;
        }

        SystemPortal::create($data);

        return redirect()
            ->route('portals-management.index')
            ->with('success', 'System portal created successfully.');
    }

    public function update(UpdateSystemPortalRequest $request, SystemPortal $portal)
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        $removeImage = filter_var($data['remove_image'] ?? false, FILTER_VALIDATE_BOOLEAN);
        unset($data['image'], $data['remove_image']);

        $previousImage = $portal->getAttribute('image');
        if ($image !== null) {
            $imagePath = $image->store('system-portals', 'public');
            if ($imagePath === false) {
                throw new RuntimeException('Unable to store the uploaded system portal image.');
            }

            $data['image'] = $imagePath;
        } elseif ($removeImage) {
            $data['image'] = null;
        }

        $portal->update($data);

        if (($image !== null || $removeImage) && $previousImage !== null) {
            if (! Storage::disk('public')->delete($previousImage)) {
                throw new RuntimeException('Unable to remove the previous system portal image.');
            }
        }

        return redirect()
            ->route('portals-management.index')
            ->with('success', 'System portal updated successfully.');
    }

    public function destroy(SystemPortal $portal)
    {
        $image = $portal->getAttribute('image');
        $portal->delete();

        if ($image !== null) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('portals-management.index')
            ->with('success', 'System portal deleted successfully.');
    }
}
