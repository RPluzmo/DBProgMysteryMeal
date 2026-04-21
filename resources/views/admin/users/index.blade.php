<x-layout title="Lietotāju pārvaldība">
    <section class="panel panel-page">
        <div class="panel__head panel__head-actions">
            <div>
                <h2>Lietotāji</h2>
                <p>Izveido, rediģē vai deaktivizē lietotājus.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="button button--primary">Jauns lietotājs</a>
        </div>

        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Vārds</th>
                        <th>E-pasts</th>
                        <th>Loma</th>
                        <th>Statuss</th>
                        <th>Darbības</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>{{ $user->is_active ? 'Aktīvs' : 'Neaktīvs' }}</td>
                            <td class="table-actions">
                                <a href="{{ route('admin.users.edit', $user) }}" class="button button--secondary">Rediģēt</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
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

        {{ $users->links() }}
    </section>
</x-layout>
