{{-- filepath: resources/views/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filter --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="GET" action="{{ route('dashboard') }}" class="grid gap-4 md:grid-cols-3">
                        {{-- Status --}}
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                Status
                            </label>
                            <select name="status" id="status"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">All</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Name --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                Name
                            </label>
                            <input type="text" name="name" id="name" value="{{ request('name') }}"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                E-mail
                            </label>
                            <input type="text" name="email" id="email" value="{{ request('email') }}"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                Phone
                            </label>
                            <input type="text" name="phone" id="phone" value="{{ request('phone') }}"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        {{-- Date from --}}
                        <div>
                            <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">
                                Date from
                            </label>
                            <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        {{-- Date to --}}
                        <div>
                            <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">
                                Date to
                            </label>
                            <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        <div class="md:col-span-3 flex items-center gap-2">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                Apply filters
                            </button>

                            <a href="{{ route('dashboard') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 bg-white hover:bg-gray-50">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tickets Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        ID</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Subject</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Status</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Customer</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Created at</th>
                                    <th class="px-4 py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($tickets as $ticket)
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-gray-900">
                                            {{ $ticket->id }}
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-gray-900">
                                            {{ $ticket->subject }}
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap">
                                            <span @class([
                                                'inline-flex items-center px-2 py-1 rounded-full text-xs',
                                                'bg-yellow-100 text-yellow-800' => $ticket->status?->value === 'new',
                                                'bg-blue-100 text-blue-800' => $ticket->status?->value === 'in_progress',
                                                'bg-green-100 text-green-800' => $ticket->status?->value === 'done',
                                            ])>
                                                {{ $ticket->status?->name ?? $ticket->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-gray-900">
                                            {{ $ticket->customer?->name ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-gray-500">
                                            {{ $ticket->created_at?->format('Y-m-d H:i') }}
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-right">
                                            <a href="{{ route('tickets.show', $ticket) }}"
                                                class="text-indigo-600 hover:text-indigo-900 text-sm">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                                            No tickets found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $tickets->withQueryString()->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
