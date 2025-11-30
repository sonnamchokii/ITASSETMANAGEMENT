@extends('admin.dashboard') {{-- or use your layout --}}
@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold text-gray-800">Import (Coming Soon)</h1>
    <p class="mt-2 text-gray-600">Bulk import of Assets, Users, and Accessories will be available soon.</p>
    <a href="{{ route('admin.dashboard') }}" class="mt-4 inline-block text-purple-600">&larr; Back to Dashboard</a>
</div>
@endsection