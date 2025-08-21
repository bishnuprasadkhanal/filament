<div class="space-y-1">
    <div class="flex items-center">
        <span class="font-semibold text-primary-600">{{ $record->name ?? '-' }}</span>
    </div>
    <div class="flex items-center">
        <span class="text-gray-600">{{ $record->email ?? '-' }}</span>
    </div>
    <div class="flex items-center">
        <span class="text-gray-600">{{ $record->phone ?? '-' }}</span>
    </div>
</div>
