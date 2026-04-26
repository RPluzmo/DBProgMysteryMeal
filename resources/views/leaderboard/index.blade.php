<x-layout title="Leaderboard">
    <section class="panel panel-page">
        <div class="panel__head">
            <h2>Leaderboard</h2>
        </div>

        <form method="GET" action="{{ route('leaderboard') }}" class="form-grid leaderboard-filters">
            <div class="form-field">
                <label for="user">Lietotāju filtrs</label>
                <input
                    id="user"
                    type="text"
                    name="user"
                    value="{{ $filters['user'] }}"
                    placeholder="Meklet pec lietotāj vārda..."
                >
            </div>

            <div class="form-field">
                <label for="sort">Kārtošana</label>
                <select id="sort" name="sort">
                    @foreach ($sortOptions as $sortKey => $sortLabel)
                        <option value="{{ $sortKey }}" @selected($filters['sort'] === $sortKey)>{{ $sortLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="button button--primary">Pielietot filtrus</button>
                <a href="{{ route('leaderboard') }}" class="button button--secondary">Notīrit</a>
            </div>
        </form>

        <div class="leaderboard-sections">
            @foreach ($modeLabels as $modeKey => $modeLabel)
                @php($scores = $scoresByMode[$modeKey] ?? collect())

                <article class="panel-inner">
                    <div class="panel__head panel__head--compact">
                        <h2>{{ $modeLabel }}</h2>
                    </div>

                    @if ($scores->count() > 0)
                        <div class="table-shell">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Lietotājs</th>
                                        <th>Punkti</th>
                                        <th>Laiks</th>
                                        <th>Datums</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($scores as $score)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $score->user?->name ?? 'Viesis' }}</td>
                                            <td>{{ $score->score }}</td>
                                            <td>{{ $score->survival_seconds }} s</td>
                                            <td>{{ $score->created_at?->format('d.m.Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <div>
                                <strong>Nav atrastu rezultatu</strong>
                            </div>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
</x-layout>

