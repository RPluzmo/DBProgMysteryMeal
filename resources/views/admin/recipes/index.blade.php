<x-layout title="Recepšu pārvaldība">
    <section class="panel panel-page">
        <div class="panel__head panel__head-actions">
            <div>
                <h2>Receptes</h2>
                <p>Pārvaldi lokāli saglabātās receptes.</p>
            </div>
            <a href="{{ route('admin.recipes.create') }}" class="button button--primary">Jauna recepte</a>
        </div>

        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nosaukums</th>
                        <th>Autors</th>
                        <th>Grūtība</th>
                        <th>Laiks</th>
                        <th>Darbības</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recipes as $recipe)
                        <tr>
                            <td>{{ $recipe->title }}</td>
                            <td>{{ $recipe->user?->name ?? 'Seed' }}</td>
                            <td>{{ $recipe->difficulty }}</td>
                            <td>{{ $recipe->cook_minutes }} min</td>
                            <td class="table-actions">
                                <a href="{{ route('admin.recipes.edit', $recipe) }}" class="button button--secondary">Rediģēt</a>
                                <form method="POST" action="{{ route('admin.recipes.destroy', $recipe) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button button--secondary">Dzēst</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $recipes->links() }}
    </section>
</x-layout>
