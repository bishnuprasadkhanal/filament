<div class="space-y-6 p-4">
    <!-- Personal Information -->
    <div class="bg-gray-800 bg-opacity-75 p-4 rounded-lg">
        <h3 class="text-lg font-semibold text-white mb-3 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Personal Information
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-300">Full Name</label>
                <p class="text-white">{{ $record->name }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-300">Email Address</label>
                <p class="text-white">{{ $record->email }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-300">Phone Number</label>
                <p class="text-white">{{ $record->phone }}</p>
            </div>
        </div>
    </div>

    <!-- Appointment Details -->
    <div class="bg-gray-800 bg-opacity-75 p-4 rounded-lg">
        <h3 class="text-lg font-semibold text-white mb-3 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            Appointment Details
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-300">Service</label>
                <p class="text-white">{{ $record->service->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-300">Medium</label>
                <p class="text-white">{{ $record->consultation_type }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-300">Preferred Date</label>
                <p class="text-white">{{ \Carbon\Carbon::parse($record->preferred_date)->format('F j, Y') }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-300">Preferred Time</label>
                <p class="text-white">{{ $record->preferred_time }}</p>
            </div>
            <div class="col-span-1 md:col-span-2">
                <label class="text-sm font-medium text-gray-300">Message</label>
                <p class="text-white">{{ $record->message }}</p>
            </div>
        </div>
    </div>

    <!-- Status -->
    <div class="bg-gray-800 bg-opacity-75 p-4 rounded-lg">
        <h3 class="text-lg font-semibold text-white mb-3 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Status
        </h3>
        <span
            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $record->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($record->status === 'cancelled' ? 'bg-red-100 text-red-800' : ($record->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800')) }}">
            {{ ucfirst($record->status) }}
        </span>
    </div>
</div>
