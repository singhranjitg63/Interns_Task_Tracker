<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreInternRequest;
use App\Http\Requests\UpdateInternRequest;
use App\Models\InternProfile;
use App\Repositories\InternRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * InternController
 * Team-Lead-only CRUD for intern records (doc §3.2).
 * All authorization is delegated to InternPolicy via $this->authorize().
 * All data access is delegated to InternRepository — no queries here.
 */
class InternController extends Controller
{
    public function __construct(protected InternRepository $interns) {}

    /**
     * GET /interns
     * Paginated intern list with search + status filter.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', InternProfile::class);

        $interns = $this->interns->list(
            search: $request->string('search')->toString() ?: null,
            status: $request->string('status')->toString() ?: null,
        );

        return view('interns.index', compact('interns'));
    }

    /**
     * GET /interns/create
     * Show the "Add Intern" form.
     */
    public function create(): View
    {
        $this->authorize('create', InternProfile::class);

        return view('interns.create');
    }

    /**
     * POST /interns
     * Validate via StoreInternRequest, then create through the repository.
     */
    // replace store() with:
    // Validate via StoreInternRequest, create via repository, passing the uploaded image through
    public function store(StoreInternRequest $request): RedirectResponse
    {
        $this->interns->create($request->validated(), $request->file('image'));

        return redirect()->route('interns.index')->with('success', 'Intern added successfully.');
    }

    /**
     * GET /interns/{intern}
     * Show one intern's profile (read-only).
     */
    public function show(InternProfile $intern): View
    {
        $this->authorize('view', $intern);

        return view('interns.show', ['intern' => $intern->load('user')]);
    }

    /**
     * GET /interns/{intern}/edit
     * Show the "Edit Intern" form pre-filled with current data.
     */
    public function edit(InternProfile $intern): View
    {
        $this->authorize('update', $intern);

        return view('interns.edit', compact('intern'));
    }

    /**
     * PUT/PATCH /interns/{intern}
     * Validate via UpdateInternRequest, then update through the repository.
     */
    // replace update() with:
    // Validate via UpdateInternRequest, update via repository, passing the uploaded image through
    public function update(UpdateInternRequest $request, InternProfile $intern): RedirectResponse
    {
        $this->interns->update($intern, $request->validated(), $request->file('image'));

        return redirect()->route('interns.index')->with('success', 'Intern details updated.');
    }

    /**
     * DELETE /interns/{intern}
     * Soft-delete the intern (and their user account).
     */
    public function destroy(InternProfile $intern): RedirectResponse
    {
        $this->authorize('delete', $intern);

        $this->interns->delete($intern);

        return redirect()
            ->route('interns.index')
            ->with('success', 'Intern removed.');
    }

    /**
     * PATCH /interns/{intern}/toggle-status
     * §3.2: "Activate or deactivate intern account."
     */
    public function toggleStatus(InternProfile $intern): RedirectResponse
    {
        $this->authorize('update', $intern);

        $this->interns->toggleStatus($intern);

        return redirect()
            ->route('interns.index')
            ->with('success', 'Intern status updated.');
    }
}
