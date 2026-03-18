@extends('layouts.app')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-gray-800">동네 카페 탐방 일지</h1>
        <a href="{{ route('cafes.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            새 카페 등록
        </a>
    </div>

    @if($cafes->isEmpty())
        <div class="text-center py-20 text-gray-500">
            <p class="text-lg">아직 등록된 카페가 없습니다</p>
            <a href="{{ route('cafes.create') }}" class="text-blue-600 hover:underline mt-2 inline-block">
                첫 번째 카페를 등록해보세요!
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($cafes as $cafe)
                <a href="{{ route('cafes.show', $cafe) }}"
                   class="block bg-white rounded-xl shadow hover:shadow-md transition p-5">
                    <h2 class="text-lg font-semibold text-gray-800 mb-1">{{ $cafe->name }}</h2>
                    <p class="text-sm text-gray-500 mb-2">{{ $cafe->address }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-400">{{ $cafe->visited_at->format('Y-m-d') }}</span>
                        <span>@for($i = 0; $i < $cafe->rating; $i++)⭐@endfor</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
