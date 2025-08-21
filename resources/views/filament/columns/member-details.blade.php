<div class="space-y-1">
    <div class="font-bold">{{ $record->name }}</div>
    
    @if($record->email)
        <div class="text-gray-600 text-sm">{{ $record->email }}</div>
    @endif
    
    @if($record->position)
        <div class="text-gray-500 italic text-sm">{{ $record->position }}</div>
    @endif
</div>