{{-- filepath: resources/views/tickets/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Ticket #{{ $ticket->id }}
            </h2>
            <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                ← Back to dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-2 rounded text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Subject</h3>
                        <p class="mt-1 text-gray-700">{{ $ticket->subject }}</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Message</h3>
                        <p class="mt-1 text-gray-700 whitespace-pre-line">
                            {{ $ticket->message ?: '—' }}
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Customer</h3>
                            <dl class="mt-1 text-sm text-gray-700">
                                <div>
                                    <dt class="inline-block font-semibold">Name:</dt>
                                    <dd class="inline-block">{{ $ticket->customer?->name ?? '—' }}</dd>
                                </div>
                                <div>
                                    <dt class="inline-block font-semibold">E-mail:</dt>
                                    <dd class="inline-block">{{ $ticket->customer?->email ?? '—' }}</dd>
                                </div>
                                <div>
                                    <dt class="inline-block font-semibold">Phone:</dt>
                                    <dd class="inline-block">{{ $ticket->customer?->phone ?? '—' }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Meta</h3>
                            <dl class="mt-1 text-sm text-gray-700">
                                <div>
                                    <dt class="inline-block font-semibold">Status:</dt>
                                    <dd class="inline-block">
                                        <span @class([
                                            'inline-flex items-center px-2 py-1 rounded-full text-xs',
                                            'bg-yellow-100 text-yellow-800' => $ticket->status?->value === 'new',
                                            'bg-blue-100 text-blue-800' => $ticket->status?->value === 'in_progress',
                                            'bg-green-100 text-green-800' => $ticket->status?->value === 'done',
                                        ])>
                                            {{ $ticket->status?->name ?? $ticket->status }}
                                        </span>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="inline-block font-semibold">Created at:</dt>
                                    <dd class="inline-block">{{ $ticket->created_at?->format('Y-m-d H:i') }}</dd>
                                </div>
                                <div>
                                    <dt class="inline-block font-semibold">Answered at:</dt>
                                    <dd class="inline-block">{{ $ticket->answered_at?->format('Y-m-d H:i') ?? '—' }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    @if ($ticket->getMedia('attachments')->isNotEmpty())
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Attachments</h3>
                            <ul class="mt-1 text-sm text-indigo-600">
                                @foreach ($ticket->getMedia('attachments') as $media)
                                    <li>
                                        <a href="{{ $media->getUrl() }}" target="_blank" class="hover:underline">
                                            {{ $media->file_name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('tickets.updateStatus', $ticket) }}"
                        class="flex items-center gap-3">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                Change status
                            </label>
                            <select name="status" id="status"
                                class="block w-48 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(($ticket->status?->value ?? $ticket->status) === $status->value)>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="mt-6 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Update
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
