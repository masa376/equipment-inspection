<x-app-layout title="保守記録の編集">
    <h1 class="mb-4 text-xl font-bold">保守記録の編集</h1>

    <form action="{{ route('maintenance-records.update', $record) }}" method="POST" class="max-w-xl space-y-4 rounded bg-white p-6 shadow">
        @csrf
        @method('PUT')
        @include('maintenance-records._form')

        <div class="flex gap-2">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">更新する</button>
            <a href="{{ route('maintenance-records.index') }}" class="rounded border border-gray-300 px-4 py-2">戻る</a>
        </div>
    </form>
</x-app-layout>