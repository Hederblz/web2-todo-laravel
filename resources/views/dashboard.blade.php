<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Minhas Listas de Tarefas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form action="{{ route('lists.store') }}" method="POST" class="flex gap-4">
                    @csrf
                    <input type="text" name="name" placeholder="Nome da nova lista (ex: Estudos)" required 
                           class="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                        Criar Lista
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($todoLists as $list)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">{{ $list->name }}</h3>
                        
                        <ul class="flex-1 mb-4">
                            @forelse($list->tasks as $task)
                                <li class="flex items-center mb-2">
                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="m-0 p-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="checkbox" onChange="this.form.submit()" class="mr-3 rounded border-gray-300 text-indigo-600 shadow-sm" {{ $task->is_completed ? 'checked' : '' }}>
                                    </form>
                                    <span class="{{ $task->is_completed ? 'line-through text-gray-400' : 'text-gray-700' }}">
                                        {{ $task->title }}
                                    </span>
                                </li>
                            @empty
                                <li class="text-sm text-gray-500">Nenhuma tarefa.</li>
                            @endforelse
                        </ul>

                        <form action="{{ route('tasks.store') }}" method="POST" class="mt-auto flex gap-2">
                            @csrf
                            <input type="hidden" name="todo_list_id" value="{{ $list->id }}">
                            <input type="text" name="title" placeholder="Nova tarefa..." required 
                                   class="flex-1 text-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <button type="submit" class="bg-indigo-600 text-white px-3 py-1 text-sm rounded-md hover:bg-indigo-700">
                                +
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>