@extends('layouts.app')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-8">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $cafe->name }}</h1>
                <p class="text-gray-500 mt-1">{{ $cafe->address }}</p>
            </div>
            <span class="text-2xl">@for($i = 0; $i < $cafe->rating; $i++)⭐@endfor</span>
        </div>

        <div class="border-t pt-4 space-y-4">
            <div>
                <span class="text-sm font-medium text-gray-500">방문 날짜</span>
                <p class="text-gray-800">{{ $cafe->visited_at->format('Y년 m월 d일') }}</p>
            </div>

            <div>
                <span class="text-sm font-medium text-gray-500">메모</span>
                <p class="text-gray-800 whitespace-pre-line">{{ $cafe->notes ?? '메모가 없습니다.' }}</p>
            </div>
        </div>

        <div class="flex gap-3 mt-8 border-t pt-6">
            <a href="{{ route('cafes.edit', $cafe) }}"
               class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
                수정
            </a>
            <form action="{{ route('cafes.destroy', $cafe) }}" method="POST"
                  onsubmit="return confirm('정말 삭제하시겠습니까?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-600 text-white px-5 py-2 rounded-lg hover:bg-red-700 transition">
                    삭제
                </button>
            </form>
            <a href="{{ route('cafes.index') }}"
               class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-300 transition">
                목록으로
            </a>
        </div>
    </div>
@endsection
