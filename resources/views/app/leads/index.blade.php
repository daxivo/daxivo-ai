@extends('layouts.app')

@section('title', 'Website Leads')

@section('content')
<div>
    <h1 class="text-2xl font-semibold">Website Leads</h1>
    <p class="text-sm text-slate-500">Demo requests submitted via the public website contact form.</p>
</div>

<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-left text-xs font-semibold uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Contact</th>
                <th class="px-4 py-3">Company</th>
                <th class="px-4 py-3">Message</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Received</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
            @forelse($leads as $lead)
                <tr>
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $lead->name }}</div>
                        <div class="text-xs text-slate-500">{{ $lead->work_email }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div>{{ $lead->company }}</div>
                        <div class="text-xs text-slate-500">Team: {{ $lead->team_size ?? '—' }}</div>
                    </td>
                    <td class="px-4 py-3 max-w-md text-slate-600 dark:text-slate-300">{{ $lead->message }}</td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('app.leads.update', $lead) }}">
                            @csrf @method('PUT')
                            <select name="status" onchange="this.form.submit()" class="rounded border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-2 py-1 text-xs">
                                @foreach(['new', 'contacted', 'qualified', 'archived'] as $st)
                                    <option value="{{ $st }}" @selected($lead->status === $st)>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $lead->created_at?->toDateString() }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No leads submitted yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $leads->links() }}
@endsection
