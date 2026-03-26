<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminUsersController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->value();

        $users = User::query()
            ->withTrashed()
            ->with('company:id,name')
            ->when($q !== '', function ($builder) use ($q) {
                $like = '%'.$q.'%';
                $builder->where(function ($w) use ($like) {
                    $w->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $totalCount = User::withTrashed()->count();
        $activeCount = User::query()->where('is_active', true)->count();
        $blockedCount = User::query()->where('is_active', false)->count();
        $deletedCount = User::onlyTrashed()->count();

        return view('admin.users.index', [
            'users' => $users,
            'searchQ' => $q,
            'totalCount' => $totalCount,
            'activeCount' => $activeCount,
            'blockedCount' => $blockedCount,
            'deletedCount' => $deletedCount,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['is_active' => true, 'role' => 'company_admin']),
            'companies' => Company::query()->orderBy('name')->get(['id', 'name']),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUserPayload($request, null);
        $this->normalizeRoleCompany($validated);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'contact_email' => $validated['contact_email'] ?? null,
            'password' => $validated['password'],
            'role' => $validated['role'],
            'company_id' => $validated['company_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.users.index')->with('status', __('hub.admin.user_created'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'companies' => Company::query()->orderBy('name')->get(['id', 'name']),
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUserPayload($request, $user);
        $this->normalizeRoleCompany($validated);

        if ($user->role === 'super_admin' && ($validated['role'] ?? '') !== 'super_admin') {
            if ($this->otherSuperAdminCount($user) === 0) {
                return back()->withErrors(['role' => __('hub.admin.last_super_admin')])->withInput();
            }
        }

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'contact_email' => $validated['contact_email'] ?? null,
            'role' => $validated['role'],
            'company_id' => $validated['company_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return redirect()->route('admin.users.index')->with('status', __('hub.admin.user_updated'));
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            abort(403);
        }

        if ($user->role === 'super_admin' && $this->otherSuperAdminCount($user) === 0) {
            return back()->with('error', __('hub.admin.last_super_admin_delete'));
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', __('hub.admin.user_deleted'));
    }

    public function restore(int $id): RedirectResponse
    {
        $model = User::onlyTrashed()->findOrFail($id);
        $model->restore();

        return redirect()->route('admin.users.index')->with('status', __('hub.admin.user_restored'));
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            abort(403);
        }

        if ($user->trashed()) {
            return back()->with('error', __('hub.admin.cannot_toggle_trashed'));
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('status', $user->is_active ? __('hub.admin.user_activated') : __('hub.admin.user_blocked'));
    }

    public function invoices(User $user): View|RedirectResponse
    {
        if ($user->company_id === null) {
            return redirect()->route('admin.users.index')->with('error', __('hub.admin.no_company_invoices'));
        }

        $company = $user->company;
        $variableBalance = $company ? (float) $company->balance : 0.0;
        $callsApprox = $variableBalance > 0 ? (int) round($variableBalance / 0.34) : 0;
        $monthlyFixed = (float) config('hub.monthly_fixed_gel', 800);
        $cid = (int) $user->company_id;

        $invoiceRows = collect(Storage::disk('local')->allFiles('invoices'))
            ->filter(fn (string $path) => str_ends_with($path, '.pdf'))
            ->map(function (string $path) {
                if (preg_match('#^invoices/(\d{4}-\d{2})/company-(\d+)\.pdf$#', $path, $m)) {
                    return [
                        'path' => $path,
                        'month' => $m[1],
                        'company_id' => (int) $m[2],
                    ];
                }

                return null;
            })
            ->filter()
            ->filter(fn ($row) => $row['company_id'] === $cid)
            ->sortByDesc('month')
            ->values();

        return view('admin.users.invoices', [
            'targetUser' => $user,
            'invoiceRows' => $invoiceRows,
            'monthlyFixed' => $monthlyFixed,
            'variableBalance' => $variableBalance,
            'callsApprox' => $callsApprox,
        ]);
    }

    public function downloadInvoice(User $user, string $month): StreamedResponse
    {
        if ($user->company_id === null) {
            abort(404);
        }

        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            abort(404);
        }

        $path = "invoices/{$month}/company-{$user->company_id}.pdf";

        if (! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return Storage::disk('local')->download($path);
    }

    private function otherSuperAdminCount(User $user): int
    {
        return User::query()
            ->where('role', 'super_admin')
            ->whereKeyNot($user->getKey())
            ->count();
    }

    /**
     * @return array<string, mixed>
     */
    private function validateUserPayload(Request $request, ?User $user): array
    {
        $userId = $user?->getKey();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'contact_email' => [
                'nullable',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'contact_email')->ignore($userId),
            ],
            'role' => ['required', 'string', Rule::in(['super_admin', 'moderator', 'company_admin'])],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
        ];

        if ($user === null) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        } else {
            $rules['password'] = ['nullable', 'string', 'min:8', 'confirmed'];
        }

        return $request->validate($rules);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function normalizeRoleCompany(array &$validated): void
    {
        $role = $validated['role'] ?? '';
        if (in_array($role, ['super_admin', 'moderator'], true)) {
            $validated['company_id'] = null;

            return;
        }

        if ($role === 'company_admin' && empty($validated['company_id'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'company_id' => __('hub.admin.company_required'),
            ]);
        }
    }
}
