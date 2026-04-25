<x-layout title="Lomu parvaldiba">
    <section class="panel panel-page">
        <div class="panel__head panel__head-actions">
            <div>
                <h2>Lomu parvaldiba</h2>
                <p>Seit vari piešķirt vai noņemt administratora tiesibas.</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="button button--secondary">Atvert lietotaju CRUD</a>
        </div>

        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Vards</th>
                        <th>E-pasts</th>
                        <th>Loma</th>
                        <th>Mainit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td class="table-actions">
                                <form method="POST" action="{{ route('admin.roles.update', $user) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="role" value="{{ $user->role === 'admin' ? 'user' : 'admin' }}">
                                    <button type="submit" class="button button--secondary">
                                        {{ $user->role === 'admin' ? 'Nonemt admin' : 'Padarit par admin' }}
                                    </button>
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
