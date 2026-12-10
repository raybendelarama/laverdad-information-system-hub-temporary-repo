<?php

namespace App\Http\Controllers;

use App\Models\SystemPortal;
use Illuminate\Http\Request;

class HubController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $search = \is_string($search) ? trim($search) : '';

        $visiblePortals = SystemPortal::query()->where('show_on_hub', true);

        $departments = (clone $visiblePortals)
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

        $sort = $request->query('sort', 'asc');
        $sort = \is_string($sort) && \in_array($sort, ['asc', 'desc'], true) ? $sort : 'asc';

        $perPageOptions = [3, 6, 12, 24, 48];
        $perPage = filter_var($request->query('per_page', 6), FILTER_VALIDATE_INT);
        $perPage = \in_array($perPage, $perPageOptions, true) ? $perPage : 6;

        $systemsQuery = (clone $visiblePortals)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%");
                });
            })
            ->when($category !== 'all', fn ($query) => $query->where('department', $category))
            ->when($status !== 'all', fn ($query) => $query->where('status', $status));

        $systems = (clone $systemsQuery)
            ->orderBy('title', $sort)
            ->paginate($perPage)
            ->withQueryString();

        $moduleCount = (clone $visiblePortals)->count();

        $departmentOptions = $departments
            ->map(fn (string $department) => [
                'key' => $department,
                'label' => $department,
                'active' => $category === $department,
            ])
            ->prepend([
                'key' => 'all',
                'label' => 'All Categories',
                'active' => $category === 'all',
            ])
            ->values()
            ->all();

        return view('hub', [
            'systems' => $systems,
            'total' => $systems->total(),
            'moduleCount' => $moduleCount,
            'departmentCount' => $departments->count(),
            'hasSystems' => $moduleCount > 0,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'sort' => $sort,
            'perPage' => $perPage,
            'perPageOptions' => $perPageOptions,
            'departmentOptions' => $departmentOptions,
        ]);
    }
}
