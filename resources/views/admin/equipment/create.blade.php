<x-app-layout title="装置の登録">
    <h1 class="mb-4 text-xl font-bold">装置の登録</h1>

    <form action="{{ route('admin.equipment.store') }}" method="POST" class="max-w-xl space-y-4 rounded bg-white p-6 shadow">
        @csrf
        @include('admin.equipment._form')

        <div class="flex gap-2">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">登録する</button>
            <a href="{{ route('admin.equipment.index') }}" class="rounded border border-gray-300 px-4 py-2">戻る</a>
        </div>
    </form>
</x-app-layout>