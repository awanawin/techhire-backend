@props(['score', 'status'])
<span class="portal-badge">{{ $status === 'NOT_ASSESSED' ? 'Belum dinilai' : $score.'% kecocokan' }}</span>
