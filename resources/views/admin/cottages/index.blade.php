<x-app-layout title="Manage Cottages">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">&larr; Admin Dashboard</a>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Cottages Inventory</h1>
        </div>
        <a href="{{ route('admin.cottages.create') }}" class="rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">
            + Add Cottage
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="divide-y divide-slate-100 lg:hidden">
            @forelse ($cottages as $cottage)
                <article class="space-y-3 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="break-words text-sm font-semibold text-slate-900">{{ $cottage->name }}</h2>
                            <p class="mt-0.5 text-xs capitalize text-slate-500">{{ $cottage->category }} · {{ $cottage->capacity }} guests</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $cottage->status->value === 'available' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $cottage->status->label() }}</span>
                    </div>
                    <dl class="grid grid-cols-2 gap-3 border-t border-slate-100 pt-3 text-xs">
                        <div>
                            <dt class="text-slate-500">Day rate</dt>
                            <dd class="font-semibold text-slate-900">&#8369;{{ number_format((float) $cottage->day_rate, 2) }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Overnight</dt>
                            <dd class="font-semibold text-slate-900">&#8369;{{ number_format((float) $cottage->overnight_rate, 2) }}</dd>
                        </div>
                    </dl>
                    <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                        <a href="{{ route('admin.cottages.edit', $cottage) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit</a>
                        <form method="POST" action="{{ route('admin.cottages.destroy', $cottage) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">Delete</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="p-6 text-center text-sm text-slate-500">No cottages have been added.</p>
            @endforelse
        </div>

        <div class="hidden overflow-x-auto lg:block">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                    <tr>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Capacity</th>
                        <th class="px-6 py-3">Day Rate</th>
                        <th class="px-6 py-3">Overnight</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($cottages as $cottage)
                        <tr>
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $cottage->name }}</td>
                            <td class="px-6 py-4 capitalize text-slate-600">{{ $cottage->category }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $cottage->capacity }} guests</td>
                            <td class="px-6 py-4 font-medium text-slate-900">&#8369;{{ number_format((float) $cottage->day_rate, 2) }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900">&#8369;{{ number_format((float) $cottage->overnight_rate, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $cottage->status->value === 'available' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $cottage->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.cottages.edit', $cottage) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit</a>
                                <form method="POST" action="{{ route('admin.cottages.destroy', $cottage) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
