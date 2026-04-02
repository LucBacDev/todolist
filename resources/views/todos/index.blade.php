@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-3xl font-bold">Danh sách công việc</h1>
        <a href="{{ route('todos.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Thêm công việc
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ $message }}
        </div>
    @endif

    @if (count($todos) > 0)
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium">Tiêu đề</th>
                        <th class="px-6 py-3 text-left text-sm font-medium">Mô tả</th>
                        <th class="px-6 py-3 text-left text-sm font-medium">Trạng thái</th>
                        <th class="px-6 py-3 text-left text-sm font-medium">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($todos as $todo)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <span class="{{ $todo->completed ? 'line-through text-gray-500' : '' }}">
                                    {{ $todo->title }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ Str::limit($todo->description, 50) }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('todos.toggleComplete', $todo) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-block">
                                        @if ($todo->completed)
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">✓ Hoàn thành</span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">○ Chưa làm</span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('todos.edit', $todo) }}" class="inline-block bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded mr-2">
                                    Sửa
                                </a>
                                <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="inline" onsubmit="return confirm('Bạn chắc chứ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-gray-100 p-6 rounded text-center">
            <p class="text-gray-600 mb-4">Không có công việc nào. Hãy thêm một công việc mới!</p>
            <a href="{{ route('todos.create') }}" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Thêm công việc
            </a>
        </div>
    @endif
</div>
@endsection
