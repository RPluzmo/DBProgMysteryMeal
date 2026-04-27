<x-layout title="Lomu pārvaldība">
    <section class="panel panel-page">
        <div class="panel__head panel__head-actions">
            <div>
                <h2>Lomu pārvaldība</h2>
            </div>
        </div>

        <div class="table-shell">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Vārds</th>
                        <th>E-pasts</th>
                        <th>Loma</th>
                        <th>Mainīt lomu</th>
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
                                        {{ $user->role === 'admin' ? 'Noņemt admin' : 'Padarīt par admin' }}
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
