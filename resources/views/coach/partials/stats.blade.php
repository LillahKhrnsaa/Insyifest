<section class="portal-stats-grid mb-8 fade-in" aria-label="Ringkasan operasional coach">
    <article class="portal-stat-card"><div><p>Total atlet</p><strong>{{ str_pad($totalMembers, 2, '0', STR_PAD_LEFT) }}</strong><small>{{ $activeMembers }} atlet aktif</small></div><span class="portal-stat-icon"><i data-feather="users"></i></span></article>
    <article class="portal-stat-card"><div><p>Sesi aktif</p><strong>{{ str_pad($activeMembers, 2, '0', STR_PAD_LEFT) }}</strong><small>Monitoring performa</small></div><span class="portal-stat-icon"><i data-feather="activity"></i></span></article>
    <article class="portal-stat-card"><div><p>Jadwal sesi</p><strong>{{ str_pad($totalSchedules, 2, '0', STR_PAD_LEFT) }}</strong><small>Agenda minggu ini</small></div><span class="portal-stat-icon"><i data-feather="calendar"></i></span></article>
    <article class="portal-stat-card"><div><p>Riwayat sesi</p><strong>{{ str_pad($totalAttendanceCount, 2, '0', STR_PAD_LEFT) }}</strong><small>Arsip kehadiran</small></div><span class="portal-stat-icon"><i data-feather="clipboard"></i></span></article>
</section>
