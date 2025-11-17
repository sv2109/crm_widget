<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Support Widget</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="bg-grey-50 p-4">
    <div class="max-w-md mx-auto bg-white shadow-md rounded-lg p-6 border border-gray-200">

        <h2 class="text-xl font-semibold text-gray-800 mb-4">Create ticket</h2>

        <div id="success" class="hidden mb-4 p-3 rounded bg-green-100 text-green-800 text-sm"></div>
        <div id="errors" class="hidden mb-4 p-3 rounded bg-red-100 text-red-800 text-sm"></div>

        <form id="ticketForm" enctype="multipart/form-data"class="space-y-4">

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail<span
                        class="text-red-500">*</span></label>
                <input type="text" name="email" id="email" required
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <a href="#" id="toggle-new-customer" class="text-sm text-blue-600 hover:underline mb-2 block">New
                Customer?
            </a>

            <div id="new-customer-fields" class="mt-3 hidden">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" name="name" id="name"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="phone" id="phone"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject<span
                        class="text-red-500">*</span></label>
                <input type="text" name="subject" id="subject" required
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message<span
                        class="text-red-500">*</span></label>
                <textarea name="message" id="message" rows="4" required
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div>
                <label for="attachments" class="block text-sm font-medium text-gray-700 mb-1">Attachments
                    (optional)</label>
                <input type="file" name="attachments[]" id="attachments" multiple
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-2 px-4 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Submit Ticket
                </button>
            </div>
        </form>
    </div>
    <script>
        document.getElementById('ticketForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);

            document.getElementById('success').classList.add('hidden');
            document.getElementById('errors').classList.add('hidden');

            try {
                const response = await fetch('/api/ticket/store', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                const data = await response.json();

                if (response.ok) {
                    document.getElementById('success').textContent = 'Ticket created successfully!';
                    document.getElementById('success').classList.remove('hidden');
                    form.reset();
                } else {
                    const errorMessages = data.errors ? Object.values(data.errors).flat().join('<br>') : data
                        .message;
                    document.getElementById('errors').innerHTML = errorMessages;
                    document.getElementById('errors').classList.remove('hidden');
                }
            } catch (error) {
                document.getElementById('errors').textContent = 'An unexpected error occurred.';
                document.getElementById('errors').classList.remove('hidden');
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('toggle-new-customer');
            const newCustomerFields = document.getElementById('new-customer-fields');

            toggleBtn.addEventListener('click', () => {
                const isHidden = newCustomerFields.classList.toggle('hidden');
                toggleBtn.textContent = isHidden ? 'New Customer?' : 'Hide';
            });
        });
    </script>
</body>

</html>
