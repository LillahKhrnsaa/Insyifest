<main class="member-list-page min-h-screen px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl">
        <header class="member-list-hero">
            <a href="{{ route('landing') }}" class="member-list-brand">
                <img src="{{ asset('images/logocsc.png') }}" alt="">
                <span><strong>Cikampek Swimming Club</strong><small>Aqua Motion · Administration</small></span>
            </a>
            <div class="mt-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="member-list-kicker">DATA KEANGGOTAAN</p>
                    <h1>Daftar member.</h1>
                    <p class="member-list-description">Cari dan tinjau anggota Cikampek Swimming Club.</p>
                </div>
                <div class="member-list-count"><strong>{{ $members->total() }}</strong><span>member ditemukan</span></div>
            </div>
        </header>

        <section class="member-list-panel" aria-label="Daftar member">
            <div class="member-list-toolbar">
                <label class="member-list-search">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                    <input type="search" wire:model.live="search" placeholder="Cari nama member..." aria-label="Cari nama member">
                </label>
                <a href="{{ route('landing') }}" class="member-list-home"><span aria-hidden="true">←</span> Kembali ke beranda</a>
            </div>

            <div class="overflow-x-auto">
                <table class="member-list-table">
                    <thead><tr><th>No.</th><th>Nama member</th><th>Program latihan</th><th>Tanggal daftar</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($members as $index => $member)
                            <tr>
                                <td class="member-list-number">{{ $members->firstItem() + $index }}</td>
                                <td>
                                    <div class="member-list-person"><span>{{ strtoupper(substr($member->user->name ?? 'M', 0, 1)) }}</span><div><strong>{{ $member->user->name ?? 'N/A' }}</strong><small>{{ Str::mask($member->user->email ?? '', '*', 3, 5) }}</small></div></div>
                                </td>
                                <td>{{ $member->trainingPackage->name ?? 'Belum dipilih' }}</td>
                                <td>{{ $member->created_at?->format('d M Y') ?? '-' }}</td>
                                <td><span class="member-status-pill {{ $member->status === 'AKTIF' ? 'member-status-pill--active' : 'member-status-pill--inactive' }}"><i></i>{{ $member->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="member-list-empty"><span>⌕</span><strong>Member tidak ditemukan</strong><small>Coba gunakan nama lain untuk pencarian.</small></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="member-list-pagination">{{ $members->links() }}</div>
        </section>

        <footer class="member-list-footer">© {{ date('Y') }} Cikampek Swimming Club · Aqua Motion</footer>
    </div>
</main>
