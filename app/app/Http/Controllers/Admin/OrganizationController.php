<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrganizationType;
use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrganizationRequest;
use App\Models\Organization;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Clientes e parceiros (mesma estrutura, diferenciados por "type").
 */
class OrganizationController extends Controller
{
    use SortsRecords;

    private const SLUGS = ['clientes' => OrganizationType::Client, 'parceiros' => OrganizationType::Partner];

    public function index(string $type): View
    {
        $orgType = self::SLUGS[$type];

        return view('admin.organizations.index', [
            'type' => $type,
            'orgType' => $orgType,
            'organizations' => Organization::ofType($orgType)->ordered()->with('logo')->get(),
        ]);
    }

    public function create(string $type): View
    {
        return view('admin.organizations.form', [
            'type' => $type,
            'organization' => new Organization(['type' => self::SLUGS[$type], 'is_published' => true, 'is_featured' => true]),
        ]);
    }

    public function store(OrganizationRequest $request, string $type): RedirectResponse
    {
        $org = Organization::create($request->validated() + [
            'type' => self::SLUGS[$type],
            'sort_order' => Organization::ofType(self::SLUGS[$type])->max('sort_order') + 1,
        ]);
        ActivityLogger::log('created', "Adicionou {$org->type->label()} «{$org->name}»", $org);

        return redirect()->route('admin.organizations.index', $type)->with('success', "{$org->type->label()} adicionado.");
    }

    public function edit(Organization $organization): View
    {
        return view('admin.organizations.form', [
            'type' => $this->slugFor($organization),
            'organization' => $organization->load('logo'),
        ]);
    }

    public function update(OrganizationRequest $request, Organization $organization): RedirectResponse
    {
        $organization->update($request->validated());
        ActivityLogger::log('updated', "Editou {$organization->type->label()} «{$organization->name}»", $organization);

        return redirect()->route('admin.organizations.index', $this->slugFor($organization))->with('success', 'Alterações guardadas.');
    }

    public function sort(Request $request, string $type): JsonResponse
    {
        return $this->applySort($request, Organization::ofType(self::SLUGS[$type]));
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        $organization->delete();
        ActivityLogger::log('deleted', "Eliminou {$organization->type->label()} «{$organization->name}»", $organization);

        return redirect()->route('admin.organizations.index', $this->slugFor($organization))->with('success', 'Registo eliminado.');
    }

    private function slugFor(Organization $organization): string
    {
        return array_search($organization->type, self::SLUGS, true);
    }
}
