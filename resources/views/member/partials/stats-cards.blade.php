<section class="portal-stats-grid mb-8 fade-in" aria-label="Ringkasan aktivitas">
    <article class="portal-stat-card">
        <div><p>Kehadiran</p><strong>{{ str_pad($totalAttendances ?? 0, 2, '0', STR_PAD_LEFT) }}</strong><small>Total sesi latihan</small></div>
        <span class="portal-stat-icon"><i data-feather="calendar"></i></span>
    </article>
    <article class="portal-stat-card">
        <div><p>Evaluasi</p><strong>{{ str_pad($totalRaports ?? 0, 2, '0', STR_PAD_LEFT) }}</strong><small>Laporan performa</small></div>
        <span class="portal-stat-icon"><i data-feather="file-text"></i></span>
    </article>
    <article class="portal-stat-card">
        <div><p>Coach aktif</p><strong>{{ str_pad($assignedCoaches->count(), 2, '0', STR_PAD_LEFT) }}</strong><small>Pelatih pembimbing</small></div>
        <span class="portal-stat-icon"><i data-feather="users"></i></span>
    </article>
    <article class="portal-stat-card">
        <div><p>Sesi latihan</p><strong>{{ str_pad($trainingSchedules->count(), 2, '0', STR_PAD_LEFT) }}</strong><small>Jadwal rutin mingguan</small></div>
        <span class="portal-stat-icon"><i data-feather="clock"></i></span>
    </article>
</section>
