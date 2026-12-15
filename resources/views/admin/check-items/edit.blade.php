<x-app-layout title="点検項目の編集">
    <a href="{{ route('admin.equipment.check-items.index', $equipment) }}" class="text-sm text-blue-600 hover:underline">
        ← {{ $equipment->name }}の点検項目に戻る
    </a>

    <h1 class="mt-2 mb-4 text-xl font-bold">点検項目の編集</h1>

    <form action="{{ route('admin.check-items.update', $checkItem) }}" method="POST"
        class="max-w-xl space-y-4 rounded bg-white p-6 shadow">
        @csrf
        @method('PUT')
        @include('admin.check-items._form')
        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">更新する</button>
    </form>
</x-app-layout>