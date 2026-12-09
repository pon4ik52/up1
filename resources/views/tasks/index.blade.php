<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Список задач</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; color: #000; background: #fff; }
        input, textarea, select, button { font: inherit; color: #000; }
    </style>
</head>
<body>
<main class="container py-3">
    <h1>Задачи</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <h2>Добавить задачу</h2>
    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <p><label>Название<br><input name="title" required value="{{ old('title') }}"></label></p>
        <p><label>Описание<br><textarea name="description">{{ old('description') }}</textarea></label></p>
        <p><label>Срок выполнения<br><input type="date" name="due_date" required value="{{ old('due_date') }}"></label></p>
        <button type="submit">Добавить</button>
    </form>

    <h2>Фильтр и сортировка</h2>
    <form method="GET" action="{{ route('tasks.index') }}">
        <p>
            <label>Статус<br>
                <select name="filter">
                    <option value="all" @selected($filter === 'all')>Все</option>
                    <option value="completed" @selected($filter === 'completed')>Выполненные</option>
                    <option value="not_completed" @selected($filter === 'not_completed')>Невыполненные</option>
                </select>
            </label>
        </p>
        <p>
            <label>Сортировка<br>
                <select name="sort">
                    <option value="created" @selected($sort === 'created')>По дате создания</option>
                    <option value="title" @selected($sort === 'title')>По алфавиту</option>
                </select>
            </label>
        </p>
        <button type="submit">Показать</button>
    </form>

    <h2>Список</h2>
    @forelse ($tasks as $task)
        <div>
            <p>Название: {{ $task->title }}</p>
            <p>Описание: {{ $task->description }}</p>
            <p>Срок: {{ $task->due_date->format('d.m.Y') }}</p>
            <p>Статус:
                @if ($task->status === 'completed') Выполнена
                @elseif ($task->status === 'in_progress') В процессе
                @else Не выполнена
                @endif
            </p>

            <form method="POST" action="{{ route('tasks.status', $task) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="hidden" name="sort" value="{{ $sort }}">
                <label>Изменить статус
                    <select name="status">
                        <option value="not_completed" @selected($task->status === 'not_completed')>Не выполнена</option>
                        <option value="in_progress" @selected($task->status === 'in_progress')>В процессе</option>
                        <option value="completed" @selected($task->status === 'completed')>Выполнена</option>
                    </select>
                </label>
                <button type="submit">Сохранить статус</button>
            </form>

            <button type="button" data-bs-toggle="modal" data-bs-target="#edit-{{ $task->id }}">Редактировать</button>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить</button>
            </form>
        </div>
        <hr>

        <div class="modal fade" id="edit-{{ $task->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('tasks.update', $task) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="filter" value="{{ $filter }}">
                        <input type="hidden" name="sort" value="{{ $sort }}">
                        <div class="modal-header">
                            <h2>Редактировать задачу</h2>
                            <button type="button" data-bs-dismiss="modal">Закрыть</button>
                        </div>
                        <div class="modal-body">
                            <p><label>Название<br><input name="title" required value="{{ $task->title }}"></label></p>
                            <p><label>Описание<br><textarea name="description">{{ $task->description }}</textarea></label></p>
                            <p><label>Срок выполнения<br><input type="date" name="due_date" required value="{{ $task->due_date->format('Y-m-d') }}"></label></p>
                        </div>
                        <div class="modal-footer"><button type="submit">Сохранить</button></div>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p>Задач пока нет.</p>
    @endforelse
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
