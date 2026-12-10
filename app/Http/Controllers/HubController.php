<?php

namespace App\Http\Controllers;

use App\Services\SystemsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class HubController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->query('search', '');
        $search = is_string($search) ? trim($search) : '';

        $systems = collect((new SystemsService)->getSystems())
            ->sortBy('title')
            ->values();
        $hasSystems = $systems->isNotEmpty();
        $moduleCount = $systems->count();

        $departments = $systems
            ->map(fn (array $system) => trim((string) ($system['department'] ?? '')))
            ->filter()
            ->unique(fn (string $department) => mb_strtolower($department))
            ->values();
        $departmentKeys = $departments->mapWithKeys(
            fn (string $department) => [mb_strtolower($department) => $department]
        );

        $category = $request->query('category', 'all');
        $category = is_string($category) ? mb_strtolower(trim($category)) : 'all';
        $category = $category === 'all' || $departmentKeys->has($category) ? $category : 'all';

        $status = $request->query('status', 'all');
        $status = is_string($status) && in_array($status, ['all', 'pending', 'published'], true)
            ? $status
            : 'all';

        $sort = $request->query('sort', 'asc');
        $sort = is_string($sort) && in_array($sort, ['asc', 'desc'], true) ? $sort : 'asc';

        if ($search !== '') {
            $searchTerm = mb_strtolower($search);
            $systems = $systems->filter(function (array $system) use ($searchTerm) {
                $searchableText = mb_strtolower(implode(' ', [
                    $system['title'] ?? '',
                    $system['description'] ?? '',
                ]));

                return str_contains($searchableText, $searchTerm);
            });
        }

        if ($category !== 'all') {
            $systems = $systems->filter(
                fn (array $system) => mb_strtolower(trim((string) ($system['department'] ?? ''))) === $category
            );
        }

        if ($status !== 'all') {
            $systems = $systems->filter(
                fn (array $system) => ($system['status'] ?? '') === $status
            );
        }

        if ($sort === 'desc') {
            $systems = $systems->sortByDesc('title');
        }

        $perPageOptions = [3, 6, 12, 24];
        $requestedPerPage = $request->query('per_page', 6);
        $perPage = is_string($requestedPerPage) || is_int($requestedPerPage)
            ? filter_var($requestedPerPage, FILTER_VALIDATE_INT)
            : false;
        $perPage = in_array($perPage, $perPageOptions, true) ? $perPage : 6;

        $systems = $systems->values();
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginator = new LengthAwarePaginator(
            $systems->forPage($currentPage, $perPage)->values(),
            $systems->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        $paginator->appends(array_filter([
            'search' => $search,
            'category' => $category === 'all' ? null : $category,
            'status' => $status === 'all' ? null : $status,
            'sort' => $sort === 'asc' ? null : $sort,
            'per_page' => $perPage,
        ], fn ($value) => $value !== null && $value !== ''));

        $departmentOptions = $departments
            ->map(function (string $department) use ($search, $category, $status, $sort, $perPage) {
                $key = mb_strtolower($department);
                $query = array_filter([
                    'search' => $search,
                    'category' => $key,
                    'status' => $status === 'all' ? null : $status,
                    'sort' => $sort === 'asc' ? null : $sort,
                    'per_page' => $perPage,
                ], fn ($value) => $value !== null && $value !== '');

                return [
                    'key' => $key,
                    'label' => $department,
                    'url' => route('hub', $query),
                    'active' => $category === $key,
                ];
            })
            ->prepend([
                'key' => 'all',
                'label' => 'All',
                'url' => route('hub', array_filter([
                    'search' => $search,
                    'status' => $status === 'all' ? null : $status,
                    'sort' => $sort === 'asc' ? null : $sort,
                    'per_page' => $perPage,
                ], fn ($value) => $value !== null && $value !== '')),
                'active' => $category === 'all',
            ])
            ->values()
            ->all();

        return view('hub', [
            'systems' => $paginator,
            'moduleCount' => $moduleCount,
            'departmentCount' => $departments->count(),
            'hasSystems' => $hasSystems,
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
