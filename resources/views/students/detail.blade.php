<x-layouts.app title="Student Details">

    <div class="mx-auto max-w-3xl">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <h1 class="mb-6 text-2xl font-bold text-gray-800">
                Student Details
            </h1>

            <dl class="divide-y divide-gray-200">

                <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                    <dt class="font-semibold text-gray-600">ID</dt>
                    <dd class="text-gray-800 sm:col-span-2">{{ $student->id }}</dd>
                </div>

                <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                    <dt class="font-semibold text-gray-600">Name</dt>
                    <dd class="text-gray-800 sm:col-span-2">{{ $student->name }}</dd>
                </div>

                <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                    <dt class="font-semibold text-gray-600">Email</dt>
                    <dd class="text-gray-800 sm:col-span-2">{{ $student->email }}</dd>
                </div>

                <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                    <dt class="font-semibold text-gray-600">Phone</dt>
                    <dd class="text-gray-800 sm:col-span-2">{{ $student->phone }}</dd>
                </div>

                <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                    <dt class="font-semibold text-gray-600">Address</dt>
                    <dd class="text-gray-800 sm:col-span-2">{{ $student->address ?? 'N/A' }}</dd>
                </div>

                <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                    <dt class="font-semibold text-gray-600">Date of Birth</dt>
                    <dd class="text-gray-800 sm:col-span-2">
                        {{ $student->date_of_birth?->format('d M Y') ?? 'N/A' }}
                    </dd>
                </div>

                <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                    <dt class="font-semibold text-gray-600">Age</dt>
                    <dd class="text-gray-800 sm:col-span-2">
                        {{ $student->age ?? 'Not available' }}
                    </dd>
                </div>

            </dl>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('students.edit', $student) }}"
                   class="rounded-lg bg-yellow-500 px-5 py-2.5 font-medium text-white hover:bg-yellow-600">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                   class="rounded-lg bg-gray-200 px-5 py-2.5 font-medium text-gray-700 hover:bg-gray-300">
                    Back to Students
                </a>
            </div>

        </div>
    </div>

</x-layouts.app>
